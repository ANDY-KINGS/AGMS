<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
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
        $customerId = $this->route('customer')?->id ?? $this->route('customer');

        return [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required', 
                'string', 
                'max:20', 
                Rule::unique('customers', 'phone')->ignore($customerId)
            ],
            'email' => [
                'nullable', 
                'email', 
                'max:255', 
                Rule::unique('customers', 'email')->ignore($customerId)
            ],
            'address' => ['nullable', 'string', 'max:500'],
            'national_id' => [
                'required', 
                'string', 
                'max:50', 
                Rule::unique('customers', 'national_id')->ignore($customerId)
            ],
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
            'full_name.required' => 'Full name is required.',
            'phone.required' => 'Phone number is required.',
            'phone.unique' => 'This phone number is already registered.',
            'national_id.required' => 'National ID is required.',
            'national_id.unique' => 'This National ID is already registered.',
            'email.email' => 'Please enter a valid email address.',
        ];
    }
}
