<?php

namespace App\Http\Requests\API\V1\Device;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeviceRegisterRequest extends FormRequest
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
            'imei' => 'required|string|size:15|unique:devices,imei',
            'device_type_code' => [
                'required',
                'string',
                Rule::exists('device_types', 'code')->where('active', true),
            ],
            'make' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'android_version' => 'required|string|max:20',
            'sim_carrier' => 'required|string|max:50',
            'iccid' => 'nullable|string|max:20',
            'msisdn' => 'nullable|string|max:20',
            'app_version' => 'required|string|max:20',
            'circle_id' => [
                'nullable',
                'string',
                'uuid',
                Rule::exists('circles', 'id'),
            ],
            'operator_id' => [
                'nullable',
                'string',
                'uuid',
                Rule::exists('operators', 'id'),
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'imei.required' => 'IMEI is required.',
            'imei.size' => 'IMEI must be exactly 15 characters.',
            'imei.unique' => 'This IMEI is already registered.',
            'device_type_code.required' => 'Device type is required.',
            'device_type_code.exists' => 'Invalid device type.',
            'make.required' => 'Device make is required.',
            'model.required' => 'Device model is required.',
            'android_version.required' => 'Android version is required.',
            'sim_carrier.required' => 'SIM carrier is required.',
            'app_version.required' => 'App version is required.',
            'circle_id.exists' => 'Invalid circle.',
            'operator_id.exists' => 'Invalid operator.',
        ];
    }
}
