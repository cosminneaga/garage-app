<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('contact'));
    }

    // #[Override]
    // protected function prepareForValidation()
    // {
    //     $this->replace($this->input('contact', ''));
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mobile' =>     ['required', 'string', 'min:6', 'max:40'],
            'landline' =>   ['nullable', 'string', 'min:6', 'max:40'],
            'email' =>      ['required', 'email', 'max:255'],
            'url' =>        ['nullable', 'url', 'max:255'],
            'info' =>       ['nullable', 'string', 'max:255'],
        ];
    }
}
