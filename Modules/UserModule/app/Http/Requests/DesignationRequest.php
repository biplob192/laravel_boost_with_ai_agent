<?php

namespace Modules\UserModule\app\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DesignationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Will be handled by policy
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $designationId = $this->route('designation')?->id;

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('designations', 'title')
                    ->where('tenant_id', tenant('id'))
                    ->ignore($designationId),
            ],
            'description' => 'nullable|string|max:1000',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The designation title is required.',
            'title.unique' => 'A designation with this title already exists for your school.',
        ];
    }
}
