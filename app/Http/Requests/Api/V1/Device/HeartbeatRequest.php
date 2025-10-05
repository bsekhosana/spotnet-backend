<?php

namespace App\Http\Requests\API\V1\Device;

use Illuminate\Foundation\Http\FormRequest;

class HeartbeatRequest extends FormRequest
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
            'battery_percent' => 'required|integer|min:0|max:100',
            'temperature_c' => 'nullable|numeric|min:-10|max:80',
            'net_type' => 'required|string|in:2G,3G,4G,5G,WIFI',
            'signal_dbm' => 'nullable|integer|min:-120|max:0',
            'storage_free_mb' => 'nullable|integer|min:0',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'app_version' => 'required|string|max:20',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'battery_percent.required' => 'Battery percentage is required.',
            'battery_percent.integer' => 'Battery percentage must be an integer.',
            'battery_percent.min' => 'Battery percentage must be between 0-100.',
            'battery_percent.max' => 'Battery percentage must be between 0-100.',
            'temperature_c.numeric' => 'Temperature must be a number.',
            'temperature_c.min' => 'Temperature must be between -10°C and 80°C.',
            'temperature_c.max' => 'Temperature must be between -10°C and 80°C.',
            'net_type.required' => 'Network type is required.',
            'net_type.in' => 'Invalid network type. Must be 2G, 3G, 4G, 5G, or WIFI.',
            'signal_dbm.integer' => 'Signal strength must be an integer.',
            'signal_dbm.min' => 'Signal strength must be between -120 and 0 dBm.',
            'signal_dbm.max' => 'Signal strength must be between -120 and 0 dBm.',
            'storage_free_mb.integer' => 'Free storage must be an integer.',
            'storage_free_mb.min' => 'Free storage cannot be negative.',
            'lat.numeric' => 'Latitude must be a number.',
            'lat.between' => 'Latitude must be between -90 and 90 degrees.',
            'lng.numeric' => 'Longitude must be a number.',
            'lng.between' => 'Longitude must be between -180 and 180 degrees.',
            'app_version.required' => 'App version is required.',
        ];
    }
}
