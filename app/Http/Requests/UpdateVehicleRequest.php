<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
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
        $vehicleId = $this->route('vehicle')?->id ?? $this->route('vehicle');

        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'registration_number' => [
                'required', 
                'string', 
                'max:20', 
                Rule::unique('vehicles', 'registration_number')->ignore($vehicleId)
            ],
            'make' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'])],
            'chassis_number' => ['nullable', 'string', 'max:100'],
            'current_mileage' => ['required', 'integer', 'min:0'],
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
            'customer_id.required' => 'Please select a customer.',
            'customer_id.exists' => 'Selected customer does not exist.',
            'registration_number.required' => 'Registration number is required.',
            'registration_number.unique' => 'This registration number is already registered.',
            'make.required' => 'Vehicle make is required.',
            'model.required' => 'Vehicle model is required.',
            'category.required' => 'Vehicle category is required.',
            'category.in' => 'Please select a valid category.',
            'current_mileage.required' => 'Current mileage is required.',
            'current_mileage.min' => 'Mileage cannot be negative.',
        ];
    }
}
