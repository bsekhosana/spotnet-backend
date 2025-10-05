<?php

namespace App\Http\Requests\API\V1\Device;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeviceHandshakeRequest extends FormRequest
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
                Rule::exists('devices', 'id'),
            ],
            'capabilities' => 'required|array',
            'capabilities.wifi' => 'required|boolean',
            'capabilities.bluetooth' => 'required|boolean',
            'capabilities.gps' => 'required|boolean',
            'capabilities.camera' => 'required|boolean',
            'capabilities.storage_gb' => 'required|integer|min:1',
            'capabilities.ram_gb' => 'required|integer|min:1',
            'health' => 'required|array',
            'health.battery_percent' => 'required|integer|min:0|max:100',
            'health.temperature_c' => 'nullable|numeric|min:-10|max:80',
            'health.storage_free_mb' => 'required|integer|min:0',
            'health.net_type' => 'required|string|in:2G,3G,4G,5G,WIFI',
            'health.signal_dbm' => 'nullable|integer|min:-120|max:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'device_id.required' => 'Device ID is required.',
            'device_id.exists' => 'Device not found.',
            'capabilities.required' => 'Device capabilities are required.',
            'capabilities.wifi.required' => 'WiFi capability is required.',
            'capabilities.bluetooth.required' => 'Bluetooth capability is required.',
            'capabilities.gps.required' => 'GPS capability is required.',
            'capabilities.camera.required' => 'Camera capability is required.',
            'capabilities.storage_gb.required' => 'Storage capacity is required.',
            'capabilities.storage_gb.min' => 'Storage must be at least 1GB.',
            'capabilities.ram_gb.required' => 'RAM capacity is required.',
            'capabilities.ram_gb.min' => 'RAM must be at least 1GB.',
            'health.required' => 'Device health information is required.',
            'health.battery_percent.required' => 'Battery percentage is required.',
            'health.battery_percent.min' => 'Battery percentage must be between 0-100.',
            'health.battery_percent.max' => 'Battery percentage must be between 0-100.',
            'health.storage_free_mb.required' => 'Free storage is required.',
            'health.storage_free_mb.min' => 'Free storage cannot be negative.',
            'health.net_type.required' => 'Network type is required.',
            'health.net_type.in' => 'Invalid network type.',
        ];
    }
}
