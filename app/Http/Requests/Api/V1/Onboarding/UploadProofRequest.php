<?php

namespace App\Http\Requests\API\V1\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

class UploadProofRequest extends FormRequest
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
            'selfie' => 'required|file|mimes:jpeg,jpg,png|max:5120', // 5MB max
            'sim_proof' => 'required|file|mimes:jpeg,jpg,png,pdf|max:5120', // 5MB max
            'data_contract' => 'required|file|mimes:jpeg,jpg,png,pdf|max:5120', // 5MB max
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'selfie.required' => 'Selfie photo is required.',
            'selfie.file' => 'Selfie must be a file.',
            'selfie.mimes' => 'Selfie must be a JPEG, JPG, or PNG image.',
            'selfie.max' => 'Selfie file size cannot exceed 5MB.',
            'sim_proof.required' => 'SIM proof document is required.',
            'sim_proof.file' => 'SIM proof must be a file.',
            'sim_proof.mimes' => 'SIM proof must be a JPEG, JPG, PNG, or PDF file.',
            'sim_proof.max' => 'SIM proof file size cannot exceed 5MB.',
            'data_contract.required' => 'Data contract document is required.',
            'data_contract.file' => 'Data contract must be a file.',
            'data_contract.mimes' => 'Data contract must be a JPEG, JPG, PNG, or PDF file.',
            'data_contract.max' => 'Data contract file size cannot exceed 5MB.',
        ];
    }
}
