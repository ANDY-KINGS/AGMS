<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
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
        $rules = [
            'payment_method' => ['required', Rule::in(['Cash', 'M-Pesa'])],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];

        // M-Pesa phone number is required when payment method is M-Pesa
        if ($this->input('payment_method') === 'M-Pesa') {
            $rules['mpesa_phone_number'] = ['required', 'string', 'max:20'];
        } else {
            $rules['mpesa_transaction_code'] = ['nullable', 'string', 'max:50'];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'payment_method.required' => 'Payment method is required.',
            'payment_method.in' => 'Please select a valid payment method.',
            'amount.required' => 'Payment amount is required.',
            'amount.numeric' => 'Amount must be a valid number.',
            'amount.min' => 'Payment amount must be greater than 0.',
            'amount.max' => 'Payment amount is too high.',
            'mpesa_phone_number.required' => 'M-Pesa phone number is required to initiate STK Push.',
            'mpesa_transaction_code.required' => 'M-Pesa transaction code is required for M-Pesa payments.',
        ];
    }
}
