<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\JobName;
use App\Enums\Status\WorkorderStatus;
use App\Enums\UserPermission;
use App\Enums\UserRole;
use App\Helpers\Permission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;
use Override;

class UpdateWorkorderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Permission::can(UserPermission::WORKORDER, 'update');
    }

    #[Override]
    protected function prepareForValidation()
    {
        if (!$this->user()->hasAnyRole([UserRole::ADMINISTRATOR, UserRole::MANAGER])) {
            $this->merge([
                'technician_id' => $this->user()->id,
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'odometer_on_start' =>          ['sometimes', 'nullable', 'integer', 'min:0', 'required_if:cancelled_at,null'],
            'odometer_on_finish' =>         ['sometimes', 'nullable', 'integer', 'min:0', 'prohibited_if:odometer_on_start,null', 'gte:odometer_on_start'],

            'notes' =>                      ['sometimes', 'nullable', 'string'],
            'initial_inspection_notes' =>   ['sometimes', 'nullable', 'string'],
            'part_notes' =>                 ['sometimes', 'nullable', 'string'],
            'complaint' =>                  ['sometimes', 'nullable', 'string'],
        ];

        if (Auth::user()->hasAnyRole([UserRole::ADMINISTRATOR, UserRole::MANAGER])) {
            $rules['status'] = 						['required', 'string', new Enum(WorkorderStatus::class)];
            $rules['title'] = 						['required', 'string', 'max:255', new Enum(JobName::class)];
            $rules['technician_id'] = 		['sometimes', 'nullable', 'exists:users,id'];
            $rules['labour_rate'] = 			['sometimes', 'nullable', 'decimal:2'];
        }

        return $rules;
    }

    #[Override]
    public function messages(): array
    {
        return [
            'odometer_on_start.required_if' => 'Start odometer is required',
            'odometer_on_finish.prohibited_if' => 'Finish odometer cannot be modified, cannot be less than start odometer',
        ];
    }
}
