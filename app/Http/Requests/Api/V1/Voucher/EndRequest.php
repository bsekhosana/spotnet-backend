<?php

namespace App\Http\Requests\API\V1\Voucher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EndRequest extends FormRequest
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
            'end_reason_key' => [
                'required',
                'string',
                Rule::in(['time_expired', 'operator', 'refund', 'error']),
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'end_reason_key.required' => 'End reason is required.',
            'end_reason_key.in' => 'Invalid end reason.',
        ];
    }
}
