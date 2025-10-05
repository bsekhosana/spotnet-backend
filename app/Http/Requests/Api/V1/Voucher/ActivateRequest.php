<?php

namespace App\Http\Requests\API\V1\Voucher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActivateRequest extends FormRequest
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
            'device_id' => [
                'required',
                'string',
                'uuid',
                Rule::exists('devices', 'id')->where('status_key', 'active'),
            ],
            'client_mac_suffix' => 'required|string|max:6',
            'client_name' => 'required|string|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'device_id.required' => 'Device ID is required.',
            'device_id.exists' => 'Invalid or inactive device.',
            'client_mac_suffix.required' => 'Client MAC suffix is required.',
            'client_mac_suffix.max' => 'MAC suffix cannot exceed 6 characters.',
            'client_name.required' => 'Client name is required.',
            'client_name.max' => 'Client name cannot exceed 100 characters.',
        ];
    }
}
