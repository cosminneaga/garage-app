<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\InvoiceElegantly\InvoiceElegantlyState;
use App\Enums\UserPermission;
use App\Helpers\Permission;
use Elegantly\Invoices\Enums\InvoiceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use Override;

class CreateInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Permission::can(UserPermission::INVOICE, 'store');
    }

    #[Override]
    protected function prepareForValidation()
    {
        return $this->merge([
            'due_at' => $this->input('due_at') === 'null' ? null : $this->input('due_at'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' =>                       ['sometimes', 'nullable', new Enum(InvoiceType::class)],
            'state' =>                      ['sometimes', 'nullable', new Enum(InvoiceElegantlyState::class)],
            'due_at' =>                     ['sometimes', 'nullable', 'string'],
            'discount_percentage' =>        ['sometimes', 'nullable', 'string'],
            'tax_percentage' =>             ['sometimes', 'nullable', 'string'],
        ];
    }
}
