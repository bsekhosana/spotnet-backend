<?php

namespace App\Http\Requests\API\V1\Onboarding;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:operators,phone',
            'email' => 'nullable|email|max:100',
            'circle' => [
                'nullable',
                'string',
                Rule::in(['OUTER']), // Only OUTER circle for onboarding
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'name.max' => 'Name cannot exceed 100 characters.',
            'phone.required' => 'Phone number is required.',
            'phone.max' => 'Phone number cannot exceed 20 characters.',
            'phone.unique' => 'This phone number is already registered.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'Email cannot exceed 100 characters.',
            'circle.in' => 'Invalid circle. Only OUTER circle is available for onboarding.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Default to OUTER circle if not provided
        if (!$this->has('circle')) {
            $this->merge([
                'circle' => 'OUTER',
            ]);
        }
    }
}
