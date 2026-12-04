<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\InvoiceUpdateDiscountAction;
use App\Actions\InvoiceUpdatePaymentValueAction;
use App\Actions\InvoiceUpdateRefundValueAction;
use App\Enums\InvoiceElegantly\InvoiceElegantlyState;
use App\Helpers\ResourceStringHelper;
use App\Http\Requests\CreateInvoiceRequest;
use App\Http\Requests\UpdateInvoiceDiscountRequest;
use App\Http\Requests\UpdateInvoiceDueDateRequest;
use App\Http\Requests\UpdateInvoiceNotesRequest;
use App\Http\Requests\UpdateInvoicePaymentRequest;
use App\Http\Requests\UpdateInvoiceRefundValueRequest;
use App\Models\Client;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Invoice\InvoiceElegantly;
use App\Models\Invoice\InvoiceItemElegantly;
use App\Models\Vehicle;
use App\Models\WorkRequest;
use App\Notifications\InvoiceSendClientRemainderNotification;
use App\Traits\RelatedModelGuard;
use App\Traits\ResponseMessage;
use Brick\Money\Money;
use Elegantly\Invoices\Collections\InvoiceDiscountCollection;
use Elegantly\Invoices\Collections\InvoiceTaxCollection;
use Elegantly\Invoices\Enums\InvoiceType;
use Elegantly\Invoices\InvoiceDiscount;
use Elegantly\Invoices\InvoiceTax;
use Elegantly\Invoices\Support\Party;
use Elegantly\Invoices\Support\PaymentInstruction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    use RelatedModelGuard;
    use ResponseMessage;

    public function modelIndex(Request $request, string|int $model_id): View
    {
        self::guard('show', $request, $model_id);
        $search = $request->string('search')->value();

        return view('pages.invoice.index', [
            'invoices' => Invoice::search($search)
                ->whereIn('id', self::$entity->invoices->select('id'))
                ->paginate(),
            'resource' => self::$entity,
        ]);
    }

    public function create(CreateInvoiceRequest $request, WorkRequest $workRequest)
    {
        self::guard('update', $request, $workRequest->id);
        $this->authorize('store', Invoice::class);

        dd($workRequest);

        $companyAddress = self::$entity->company->address;
        $companyContact = self::$entity->company->contact;
        $clientAddress = self::$entity->client->address;
        $clientContact = self::$entity->client->contact;
        $currency = self::$entity->company->address->country->currency;


        # route parameters
        $param = $request->safe()->all();

        $invoice = new InvoiceElegantly([
            'type' => $param['type'] ?? InvoiceType::Invoice,
            'state' => Arr::exists($param, 'state') ? InvoiceElegantlyState::tryFrom($param['state']) : InvoiceElegantlyState::DRAFT,
            'state_set_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'due_at' => $param['due_at'] ? Carbon::parse($param['due_at']) : null,
            'paid_at' => null,
            'description' => 'Thank you for your business. This invoice has been created using Garage Application.',
            'payment_instructions' => [
                ...self::$entity->company->paymentMethods->map(fn ($method) => new PaymentInstruction(
                    name: $method->type->label(),
                    description: $method->description,
                    fields: [...$method->data],
                )),
            ],
            'seller_information' => [
                'company' => self::$entity->company->name,
                'email' => $companyContact->email,
                'address' => [
                    'street' => $companyAddress->number . ' ' . $companyAddress->name,
                    'city' => $companyAddress->city->name,
                    'country' => $companyAddress->country->name,
                    'postal_code' => $companyAddress->postcode,
                ],
                'fields' => [
                    'Mobile:' => $companyContact->mobile,
                    'Landline:' => $companyContact->landline,
                    'Website:' => $companyContact->url,
                ],
            ],
            'buyer_information' => [
                'name' => self::$entity->client->name,
                'email' => $companyContact->email,
                'address' => [
                    'street' => $clientAddress->number . ' ' . $clientAddress->name,
                    'postal_code' => $clientAddress->postcode,
                    'country' => $clientAddress->country->name,
                ],
                'fields' => [
                    'Mobile:' => $clientContact->mobile,
                    'Landline:' => $clientContact->landline,
                    'Website:' => $clientContact->url,
                ],
            ],
        ]);

        $invoice->setLogoFromPath(public_path('logo-4x3.webp'));

        $invoice->configureSerialNumber(
            format: Str::repeat('P', Str::length(self::$entity->company->invoice_prefix)) . 'YYCCCCCC',
            prefix: self::$entity->company->invoice_prefix,
            year: Carbon::now()->year,
        );
        $invoice->generateSerialNumber();

        $invoice->setItems([
            ...self::$entity->workorders->flatMap(
                fn ($workorder) => $workorder->operations->map(
                    fn ($operation) => new InvoiceItemElegantly([
                        'label' => $workorder->title->label() . ' ' . $workorder->number,
                        'unit_price' => Money::of((string) round($operation->labour_cost + $operation->part?->sellingPrice ?? 0.00), $currency->code),
                        'description' => $operation->type->label() . ': ' . ResourceStringHelper::part($operation->part),
                        'discounts' => Arr::exists($param, 'discount_percentage') && $param['discount_percentage'] > 0.00 ? [[
                            // 'code' => 'DISCOUNT',
                            'percentage' => (float) $param['discount_percentage'],
                        ]] : [],
                        'taxes' => [
                            [
                                'type' => 'vat',
                                'country' => self::$entity->company->address->country->iso3,
                                'state' => self::$entity->company->address->state->name,
                                'percentage' => Arr::exists($param, 'tax_percentage') ? (float) $param['tax_percentage'] : self::$entity->company->tax_value,
                            ],
                        ],
                    ])
                )
            ),
        ]);

        return view('pages.invoice.create', [
            'pdf' => $invoice->toPdfInvoice()->denormalize(),
            'resource' => self::$entity,
            'request' => Session::flashInput($param),
            'data' => $invoice->toArray(),
        ]);
    }

    // StoreInvoiceRequest
    public function modelStore(
        Request $request,
        string|int $model_id,
        Client $client,
        Vehicle $vehicle
    ): RedirectResponse {
        self::guard('update', $request, $model_id);

        $request_data = Collection::make($request->input('data'));
        $invoice = new InvoiceElegantly($request_data->except('items')->toArray());
        $invoice->setItems([
            ...Collection::make($request_data->get('items'))
                ->map(fn ($item) => new InvoiceItemElegantly($item)),
        ]);
        DB::transaction(function () use ($invoice, $client, $vehicle, $request): InvoiceElegantly {
            $invoice->denormalize()->saveWithItems();

            $invoice->buyer_id = $client->id;
            $invoice->buyer_type = Client::class;

            $invoice->buyer()->associate($client);
            $invoice->seller()->associate(self::$entity->company);
            $invoice->vehicle()->associate($vehicle);

            $invoice->invoiceable_id = self::$entity->id;
            $invoice->invoiceable_type = $request->route()->getAction('model')->instance();



            $invoice->save();
            return $invoice;
        });

        dd([...self::$entity->invoices->map(fn ($i) => $i->id)]);

        return redirect()
            // ->intended(route('invoices.companies.edit', [$invoice, self::$entity->company]))
            ->back()
            ->with(self::flashMessage(
                'success',
                'Resource created',
                'Invoice ' . $invoice->number . ' created successfully',
            ));
    }

    public function modelEdit(Request $request, Invoice $invoice, Company $company): View
    {
        self::guard('update', $request, $company->id);
        $this->authorize('show', $invoice);

        return view('pages.invoice.edit.index', [
            'invoice' => $invoice,
        ]);
    }

    public function modelPaymentUpdate(
        UpdateInvoicePaymentRequest $request,
        Invoice $invoice,
    ): RedirectResponse {
        App::make(InvoiceUpdatePaymentValueAction::class, [
            'invoice' => $invoice,
        ])->handle(
            $request->validated('method'),
            $request->validated('value')
        );

        return redirect()
            ->back()
            ->with(self::flashMessage(
                'success',
                'Invoice updated',
                'Invoice payment value has been updated'
            ));
    }

    public function modelRefundUpdate(
        UpdateInvoiceRefundValueRequest $request,
        Invoice $invoice,
    ): RedirectResponse {
        App::make(InvoiceUpdateRefundValueAction::class, [
            'invoice' => $invoice,
        ])->handle(
            $request->validated('method'),
            $request->validated('value')
        );

        return redirect()
            ->back()
            ->with(self::flashMessage(
                'success',
                'Invoice updated',
                'Invoice refund value has been updated'
            ));
    }

    public function modelDueDateUpdate(
        UpdateInvoiceDueDateRequest $request,
        Invoice $invoice,
    ): RedirectResponse {
        $invoice->due_date = $request->validated('due_date');
        $invoice->update();

        return redirect()
            ->back()
            ->with(self::flashMessage(
                'success',
                'Invoice updated',
                'Invoice due date has been updated'
            ));
    }

    public function modelNotesUpdate(
        UpdateInvoiceNotesRequest $request,
        Invoice $invoice,
    ): RedirectResponse {
        $invoice->notes = $request->validated('notes');
        $invoice->update();

        return redirect()
            ->back()
            ->with(self::flashMessage(
                'success',
                'Invoice updated',
                'Notes has been updated'
            ));
    }

    public function modelDiscountUpdate(
        UpdateInvoiceDiscountRequest $request,
        Invoice $invoice
    ): RedirectResponse {
        App::make(InvoiceUpdateDiscountAction::class, [
            'invoice' => $invoice,
        ])->handle((float) $request->validated('discount'));

        return redirect()
            ->back()
            ->with(self::flashMessage(
                'success',
                'Invoice updated',
                'New discount has been applied'
            ));
    }

    public function modelSendARemainder(
        Request $request,
        Invoice $invoice,
    ): RedirectResponse {
        $this->authorize('update', $invoice);

        Notification::send($invoice->client, new InvoiceSendClientRemainderNotification($invoice));

        return redirect()
            ->back()
            ->with(self::flashMessage(
                'success',
                'Invoice remainder',
                'Invoice remainder has been sent to the client'
            ));
    }

    public function modelConvertPdf(
        Request $request,
        Invoice $invoice,
    ) {
        // dd($invoice->status);
        // dd(InvoiceState::tryFrom($invoice->status->value) ?? InvoiceState::Pending);

        $companyAddress = $invoice->company->address;
        $companyContact = $invoice->company->contact;
        $clientAddress = $invoice->client->address;
        $clientContact = $invoice->client->contact;

        $internal = new InvoiceElegantly([
            'type' => InvoiceType::Invoice,
            'state' => InvoiceElegantlyState::DISPUTED,
        ]);
        $internal->configureSerialNumber(
            format: 'PPP-YYCCCC',
            prefix: 'INV',
            year: now()->year,
        );
        $internal->seller_information = Party::make([
            'company' => $invoice->company->name,
            'email' => $companyContact->email,
            'address' => [
                'street' => $companyAddress->number . ' ' . $companyAddress->name,
                'city' => $companyAddress->city->name,
                'country' => $companyAddress->country->name,
                'postal_code' => $companyAddress->postcode,
            ],
            'fields' => [
                'Mobile:' => $companyContact->mobile,
                'Landline:' => $companyContact->landline,
                'Website:' => $companyContact->url,
            ],
        ]);
        $internal->buyer_information = Party::make([
            'name' => $invoice->client->name,
            'email' => $clientContact->email,
            'address' => [
                'street' => $clientAddress->number . ' ' . $clientAddress->name,
                'postal_code' => $clientAddress->postcode,
                'country' => $clientAddress->country->name,
            ],
            'fields' => [
                'Mobile:' => $clientContact->mobile,
                'Landline:' => $clientContact->landline,
                'Website:' => $clientContact->url,
            ],
        ]);
        $internal->payment_instructions = [
            new PaymentInstruction(
                name: 'Bank transfer',
                description: 'Use the invoice number as the reference.',
                fields: ['IBAN' => 'GB12ACME12345678123456'],
            ),
        ];
        $internal->setItems([
            new InvoiceItemElegantly([
                'label' => 'Investigation',
                'quantity' => 1,
                'unit_price' => Money::of('153.00', 'EUR'),
                'discounts' => new InvoiceDiscountCollection([
                    new InvoiceDiscount(code: 'WELCOME', amount: Money::of('10.00', 'EUR')),
                ]),
                'taxes' => new InvoiceTaxCollection([
                    new InvoiceTax(type: 'vat', country: 'RO', percentage: 20.00),
                ]),
            ]),
            new InvoiceItemElegantly([
                'label' => 'Replacing Part',
                'description' => 'Oil Pan replaced + gasket',
                'quantity' => 1,
                'unit_price' => Money::of('1374.21', 'EUR'),
                'taxes' => new InvoiceTaxCollection([
                    new InvoiceTax(type: 'vat', country: 'RO', percentage: 20.00),
                ]),
            ]),
        ]);

        // DB::transaction(fn () => $internal->denormalize()->saveWithItems());
        // $internal->denormalize()->save();
        $internal->denormalize();
        return $internal->toPdfInvoice()->stream();
    }
}
