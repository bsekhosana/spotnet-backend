<?php

namespace App\Http\Requests\API\V1\Voucher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IssueRequest extends FormRequest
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
            'plan_id' => [
                'required',
                'string',
                'uuid',
                Rule::exists('plans', 'id')->where('active', true),
            ],
            'payment_method_key' => [
                'required',
                'string',
                Rule::in(['CASH', 'SENDCASH', 'EFT']),
            ],
            'amount_cents' => 'required|integer|min:1',
            'operator_id' => [
                'nullable',
                'string',
                'uuid',
                Rule::exists('operators', 'id'),
            ],
            'device_id' => [
                'nullable',
                'string',
                'uuid',
                Rule::exists('devices', 'id'),
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'plan_id.required' => 'Plan ID is required.',
            'plan_id.exists' => 'Invalid or inactive plan.',
            'payment_method_key.required' => 'Payment method is required.',
            'payment_method_key.in' => 'Invalid payment method.',
            'amount_cents.required' => 'Amount is required.',
            'amount_cents.integer' => 'Amount must be in cents.',
            'amount_cents.min' => 'Amount must be greater than 0.',
            'operator_id.exists' => 'Invalid operator.',
            'device_id.exists' => 'Invalid device.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set operator_id from authenticated user if not provided
        if ($this->user() && !$this->has('operator_id')) {
            $this->merge([
                'operator_id' => $this->user()->id,
            ]);
        }
    }
}
