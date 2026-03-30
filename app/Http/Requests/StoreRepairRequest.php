<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRepairRequest extends FormRequest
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
            'diagnosis' => ['required', 'string', 'max:1000'],
            'repair_action' => ['required', 'string', 'max:1000'],
            'labor_cost' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'additional_notes' => ['nullable', 'string', 'max:1000'],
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
            'diagnosis.required' => 'Diagnosis description is required.',
            'diagnosis.max' => 'Diagnosis cannot exceed 1000 characters.',
            'repair_action.required' => 'Repair action description is required.',
            'repair_action.max' => 'Repair action cannot exceed 1000 characters.',
            'labor_cost.required' => 'Labor cost is required.',
            'labor_cost.numeric' => 'Labor cost must be a valid number.',
            'labor_cost.min' => 'Labor cost cannot be negative.',
            'labor_cost.max' => 'Labor cost is too high.',
        ];
    }
}
