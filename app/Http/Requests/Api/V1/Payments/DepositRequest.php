<?php

namespace App\Http\Requests\API\V1\Payments;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepositRequest extends FormRequest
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
            'method_key' => [
                'required',
                'string',
                Rule::in(['SENDCASH', 'EFT']),
            ],
            'amount_cents' => 'required|integer|min:100', // Minimum 1 cent (100 cents = $1.00)
            'ref' => 'required|string|max:100',
            'receipt' => 'required|file|mimes:jpeg,jpg,png,pdf|max:5120', // 5MB max
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'method_key.required' => 'Payment method is required.',
            'method_key.in' => 'Payment method must be SENDCASH or EFT.',
            'amount_cents.required' => 'Amount is required.',
            'amount_cents.integer' => 'Amount must be in cents.',
            'amount_cents.min' => 'Amount must be at least 100 cents ($1.00).',
            'ref.required' => 'Payment reference is required.',
            'ref.max' => 'Payment reference cannot exceed 100 characters.',
            'receipt.required' => 'Receipt document is required.',
            'receipt.file' => 'Receipt must be a file.',
            'receipt.mimes' => 'Receipt must be a JPEG, JPG, PNG, or PDF file.',
            'receipt.max' => 'Receipt file size cannot exceed 5MB.',
        ];
    }
}
