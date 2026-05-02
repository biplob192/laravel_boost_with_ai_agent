<?php

namespace Modules\CoreModule\app\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TenantDetailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Adjust authorization logic as needed
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $tenantDetailId = $this->route('tenant') ? $this->route('tenant')->id : null;

        return [
            'tenant_id' => [
                'required',
                'exists:tenants,id',
                Rule::unique('tenant_details', 'tenant_id')->ignore($tenantDetailId),
            ],
            'school_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'domain' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,suspended',
            'subscription_plan' => 'nullable|string|max:100',
            'subscription_expires_at' => 'nullable|date',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'tenant_id.required' => 'Please select a tenant.',
            'tenant_id.exists' => 'The selected tenant does not exist.',
            'tenant_id.unique' => 'This tenant already has details. Please edit the existing record.',
            'school_name.required' => 'School name is required.',
            'status.required' => 'Status is required.',
            'logo.image' => 'The logo must be an image file.',
            'logo.mimes' => 'The logo must be a file of type: jpeg, png, jpg, gif, svg.',
            'logo.max' => 'The logo may not be greater than 2MB.',
        ];
    }
}
