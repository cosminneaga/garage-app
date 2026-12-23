<?php

namespace App\Http\Requests;

use App\Policies\UserSettingsPolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class UpdateUserSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return App::make(UserSettingsPolicy::class)->update(Auth::user(), $this->user());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'default_company' => 		['required','integer','exists:companies,id'],
						'theme'=>								['required', 'string'],
        ];
    }
}
