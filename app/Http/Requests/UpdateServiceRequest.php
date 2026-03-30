<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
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
            'service_type' => ['required', Rule::in(['Regular', 'Full'])],
            'driver_name' => ['required', 'string', 'max:255'],
            'driver_phone' => ['required', 'string', 'max:20'],
            'driver_email' => ['nullable', 'email', 'max:255'],
            'current_mileage' => ['required', 'integer', 'min:0'],
            'service_bay_number' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['Open', 'In Progress', 'Completed', 'Closed'])],
            'service_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'service_type.required' => 'Service type is required.',
            'service_type.in' => 'Please select a valid service type.',
            'driver_name.required' => 'Driver name is required.',
            'driver_phone.required' => 'Driver phone is required.',
            'driver_email.email' => 'Please enter a valid email address.',
            'current_mileage.required' => 'Current mileage is required.',
            'current_mileage.min' => 'Mileage cannot be negative.',
            'status.required' => 'Service status is required.',
            'status.in' => 'Please select a valid status.',
            'service_bay_number.min' => 'Service bay number must be at least 1.',
        ];
    }
}
