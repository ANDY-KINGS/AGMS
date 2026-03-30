<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceChecklistRequest extends FormRequest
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
            'change_oil_filter' => ['boolean'],
            'change_oil_filter_notes' => ['nullable', 'string', 'max:500'],
            'change_oil_filter_cost' => ['nullable', 'numeric', 'min:0'],
            'check_fluids' => ['boolean'],
            'check_fluids_notes' => ['nullable', 'string', 'max:500'],
            'check_fluids_cost' => ['nullable', 'numeric', 'min:0'],
            'check_tires' => ['boolean'],
            'check_tires_notes' => ['nullable', 'string', 'max:500'],
            'check_tires_cost' => ['nullable', 'numeric', 'min:0'],
            'belts_hoses' => ['boolean'],
            'belts_hoses_notes' => ['nullable', 'string', 'max:500'],
            'belts_hoses_cost' => ['nullable', 'numeric', 'min:0'],
            'lubricate_chassis' => ['boolean'],
            'lubricate_chassis_notes' => ['nullable', 'string', 'max:500'],
            'lubricate_chassis_cost' => ['nullable', 'numeric', 'min:0'],
            'brakes_bearings' => ['boolean'],
            'brakes_bearings_notes' => ['nullable', 'string', 'max:500'],
            'brakes_bearings_cost' => ['nullable', 'numeric', 'min:0'],
            'battery' => ['boolean'],
            'battery_notes' => ['nullable', 'string', 'max:500'],
            'battery_cost' => ['nullable', 'numeric', 'min:0'],
            'exhaust' => ['boolean'],
            'exhaust_notes' => ['nullable', 'string', 'max:500'],
            'exhaust_cost' => ['nullable', 'numeric', 'min:0'],
            'cooling_system' => ['boolean'],
            'cooling_system_notes' => ['nullable', 'string', 'max:500'],
            'cooling_system_cost' => ['nullable', 'numeric', 'min:0'],
            'transmission_fluid' => ['boolean'],
            'transmission_fluid_notes' => ['nullable', 'string', 'max:500'],
            'transmission_fluid_cost' => ['nullable', 'numeric', 'min:0'],
            'lights' => ['boolean'],
            'lights_notes' => ['nullable', 'string', 'max:500'],
            'lights_cost' => ['nullable', 'numeric', 'min:0'],
            'wipers' => ['boolean'],
            'wipers_notes' => ['nullable', 'string', 'max:500'],
            'wipers_cost' => ['nullable', 'numeric', 'min:0'],
            'washer_fluid' => ['boolean'],
            'washer_fluid_notes' => ['nullable', 'string', 'max:500'],
            'washer_fluid_cost' => ['nullable', 'numeric', 'min:0'],
            'shock_absorbers' => ['boolean'],
            'shock_absorbers_notes' => ['nullable', 'string', 'max:500'],
            'shock_absorbers_cost' => ['nullable', 'numeric', 'min:0'],
            'replace_plugs' => ['boolean'],
            'replace_plugs_notes' => ['nullable', 'string', 'max:500'],
            'replace_plugs_cost' => ['nullable', 'numeric', 'min:0'],
            'change_air_filter' => ['boolean'],
            'change_air_filter_notes' => ['nullable', 'string', 'max:500'],
            'change_air_filter_cost' => ['nullable', 'numeric', 'min:0'],
            'check_brake_fluid' => ['boolean'],
            'check_brake_fluid_notes' => ['nullable', 'string', 'max:500'],
            'check_brake_fluid_cost' => ['nullable', 'numeric', 'min:0'],
            'additional_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert checkbox values to boolean
        $booleanFields = [
            'change_oil_filter', 'check_fluids', 'check_tires', 'belts_hoses',
            'lubricate_chassis', 'brakes_bearings', 'battery', 'exhaust',
            'cooling_system', 'transmission_fluid', 'lights', 'wipers',
            'washer_fluid', 'shock_absorbers', 'replace_plugs',
            'change_air_filter', 'check_brake_fluid'
        ];

        $data = $this->all();
        
        foreach ($booleanFields as $field) {
            $data[$field] = $this->boolean($field);
        }

        $this->merge($data);
    }
}
