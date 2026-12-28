<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLaundrySettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasAnyRole('owner', 'admin_cabang');
    }

    public function rules(): array
    {
        return [
            'price_per_kg' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'price_per_cm2' => ['required', 'numeric', 'min:0', 'max:100000'],
            'shirt_weight_kg' => ['required', 'numeric', 'min:0.01', 'max:10'],
            'pants_weight_kg' => ['required', 'numeric', 'min:0.01', 'max:10'],
            'jacket_weight_kg' => ['required', 'numeric', 'min:0.01', 'max:10'],
            'min_weight_kg' => ['required', 'numeric', 'min:0', 'max:50'],
            'free_delivery_km' => ['required', 'numeric', 'min:0', 'max:100'],
            'delivery_fee_per_km' => ['required', 'numeric', 'min:0', 'max:500000'],
            'max_delivery_km' => ['required', 'numeric', 'min:1', 'max:200'],
            'avg_speed_kmh' => ['required', 'integer', 'min:5', 'max:100'],
            'courier_pickup_deadline_minutes' => ['sometimes', 'required', 'integer', 'min:5', 'max:240'],
            'store_name' => ['required', 'string', 'max:120'],
            'store_tagline' => ['required', 'string', 'max:200'],
            'store_address' => ['nullable', 'string', 'max:500'],
            'store_phone' => ['nullable', 'string', 'max:30'],
            'store_whatsapp' => ['nullable', 'string', 'max:30'],
            'store_email' => ['nullable', 'email', 'max:150'],
            'store_hours' => ['nullable', 'string', 'max:120'],
            'store_latitude' => ['required', 'numeric', 'between:-90,90'],
            'store_longitude' => ['required', 'numeric', 'between:-180,180'],
        ];
    }
}
