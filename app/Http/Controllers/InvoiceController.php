<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\InvoiceStoreAction;
use App\Actions\InvoiceUpdateDiscountAction;
use App\Actions\InvoiceUpdatePaymentValueAction;
use App\Actions\InvoiceUpdateRefundValueAction;
use App\Enums\InvoiceElegantly\InvoiceElegantlyState;
use App\Http\Requests\StoreInvoiceRequest;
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
use App\Notifications\InvoiceSendClientRemainderNotification;
use App\Traits\RelatedModelGuard;
use App\Traits\ResponseMessage;
use Brick\Money\Money;
use Elegantly\Invoices\Collections\InvoiceDiscountCollection;
use Elegantly\Invoices\Collections\InvoiceTaxCollection;
use Elegantly\Invoices\Enums\InvoiceState;
use Elegantly\Invoices\Enums\InvoiceType;
use Elegantly\Invoices\InvoiceDiscount;
use Elegantly\Invoices\InvoiceTax;
use Elegantly\Invoices\Pdf\PdfInvoice;
use Elegantly\Invoices\Pdf\PdfInvoiceItem;
use Elegantly\Invoices\Support\Party;
use Elegantly\Invoices\Support\PaymentInstruction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Notification;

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

    public function modelCreate(Request $request, string|int $model_id)
    {
        self::guard('update', $request, $model_id);
        $this->authorize('store', Invoice::class);

        // return view('pages.invoice.create.index', [
        //     'resource' => self::$entity,
        //     'vehicle' => self::$entity->vehicle,
        //     'client' => self::$entity->client,
        //     'company' => self::$entity->company,
        // ]);

        // $invoice = new InvoiceElegantly([
        //     'type' => InvoiceType::Invoice,
        //     'state' => InvoiceElegantlyState::DISPUTED,
        // ]);
        // $invoice->configureSerialNumber(
        //     format: 'PPP-YYCCCC',
        //     prefix: 'INV',
        //     year: now()->year,
        // );

        $companyAddress = self::$entity->company->address;
        $companyContact = self::$entity->company->contact;
        $clientAddress = self::$entity->client->address;
        $clientContact = self::$entity->client->contact;

        // dd(self::$entity->workorders);

        $invoice = PdfInvoice::make([
            'type' => InvoiceType::Invoice,
            'state' => InvoiceElegantlyState::PAID_PARTIALLY,
            'serial_number' => self::$entity->number,
            'created_at' => self::$entity->created_at,
            'due_at' => null,
            'paid_at' => null,
            'description' => 'Thank you for your business. This invoice has been created using Garage Application.',
            'logo' => asset('logo-4x3.webp'),
            'seller' => [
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
            'buyer' => [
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
            'paymentInstructions' => [
                [
                    'name' => 'Bank Transfer',
                    'description' => 'Use the invoice number as the payment reference.',
                    'fields' => [
                        'IBAN' => 'GB12ACME12345678123456',
                        'SWIFT/BIC' => 'ACMEGB2L',
                        'Reference' => self::$entity->number,
                    ],
                ],
            ],
            // 'items' => [
            //     ...self::$entity->items->flatMap(fn($item) => $item->lineItems->map(fn($lineItem) => new PdfInvoiceItem(
            //         label: $item->job_name->label() . ' ' . $lineItem->type->label(),
            //         description: $item->workorder_number,
            //         unit_price: Money::of($lineItem->total_cost, 'EUR'),
            //         taxes: new InvoiceTaxCollection([
            //             new InvoiceTax(type: 'vat', percentage: 20)
            //         ]),
            //         discounts: new InvoiceDiscountCollection([
            //             new InvoiceDiscount(label: 'Manual Discount', percentage: 10)
            //         ])
            //     ))),
            // ],
            'items' => [
                [
                    'label' => 'Replacing Part',
                    'description' => 'Oil Pan replaced + gasket',
                    'quantity' => 1,
                    'unit_price' => Money::of('1374.21', 'EUR'),
                    'taxes' => new InvoiceTaxCollection([
                        new InvoiceTax(type: 'vat', country: 'RO', percentage: 20.00),
                    ]),
                    'discounts' => new InvoiceDiscountCollection([
                        new InvoiceDiscount(code: '1stPurchase', percentage: 20)
                    ]),
                ]
            ],
        ])->denormalize();

        return view('pages.invoice.create', ['invoice' => $invoice]);
        dd($invoice);
        return $invoice->view();
    }

    public function modelStore(
        StoreInvoiceRequest $request,
        string|int $model_id,
        Client $client,
        Vehicle $vehicle,
        InvoiceStoreAction $action
    ) {
        self::guard('update', $request, $model_id);

        $invoice = $action->handle(self::$entity, $client, $vehicle, $request->safe()->all());

        return redirect()
            ->intended(route('invoices.companies.edit', [$invoice, self::$entity->company]))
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
            )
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

        $inv = PdfInvoice::make([
            'type' => InvoiceType::Invoice,
            'state' => InvoiceState::tryFrom($invoice->status->value) ?? InvoiceState::Pending,
            'serial_number' => $invoice->number,
            'created_at' => $invoice->created_at,
            'due_at' => Carbon::createFromFormat('d-m-Y H:i', $invoice->due_date),
            'paid_at' => $invoice->paid_at ? Carbon::createFromFormat('d-m-Y H:i', $invoice->paid_at) : null,
            'description' => 'Thank you for your business. This invoice has been created using Garage Application.',
            'logo' => public_path('logo-4x3.webp'),
            'seller' => [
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
            ],
            'buyer' => [
                'name' => $invoice->client->name,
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
            'items' => [
                ...$invoice->items->flatMap(fn($item) => $item->lineItems->map(fn($lineItem) => new PdfInvoiceItem(
                    label: $item->job_name->label() . ' ' . $lineItem->type->label(),
                    description: $item->workorder_number,
                    unit_price: Money::of($lineItem->total_cost, 'EUR'),
                    taxes: new InvoiceTaxCollection([
                        new InvoiceTax(type: 'vat', percentage: 20)
                    ]),
                    discounts: new InvoiceDiscountCollection([
                        new InvoiceDiscount(label: 'Manual Discount', percentage: 10)
                    ])
                ))),
            ],
            'paymentInstructions' => [
                [
                    'name' => 'Bank Transfer',
                    'description' => 'Use the invoice number as the payment reference.',
                    'fields' => [
                        'IBAN' => 'GB12ACME12345678123456',
                        'SWIFT/BIC' => 'ACMEGB2L',
                        'Reference' => $invoice->number,
                    ],
                ],
            ],
            'fields' => [
                'Customer reference' => 'CUS-26738-00001',
            ]
        ]);


        $inv->denormalize(force: true);

        return $inv->stream();
    }
}
