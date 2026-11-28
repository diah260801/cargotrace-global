<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecordTrackingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status_at_time' => 'required|string|in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED,CANCELLED',
            'kind' => 'nullable|string|in:NORMAL,EXCEPTION',
            'location_name' => 'required|string|max:150',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'milestone_percentage' => 'nullable|integer|in:0,25,50,75,100',
            'description' => 'required|string|max:500',
            'recorded_at' => 'required|date',
        ];
    }
}
