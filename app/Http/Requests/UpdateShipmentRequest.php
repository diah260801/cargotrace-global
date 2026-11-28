<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'handler_id' => 'nullable|exists:users,id',
            'carrier_id' => 'sometimes|exists:carriers,id',
            'origin_id' => 'sometimes|exists:locations,id',
            'destination_id' => 'sometimes|exists:locations,id',
            'cargo_type' => 'sometimes|string|max:100',
            'weight_kg' => 'sometimes|numeric|min:0.1',
            'volume_m3' => 'sometimes|numeric|min:0.01',
            'expected_departure' => 'sometimes|date',
            'expected_arrival' => 'sometimes|date',
            'manual_shift_hours' => 'nullable|integer',
        ];
    }
}
