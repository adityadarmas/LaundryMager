<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'service_type' => ['nullable', 'in:baju,karpet,keduanya,pertanyaan'],
            'message' => ['required', 'string', 'max:2000'],
            'pickup_address' => ['nullable', 'string', 'max:500'],
            'estimated_distance_km' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'estimated_total' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'Nomor telepon atau WhatsApp wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'message.required' => 'Pesan atau catatan pesanan wajib diisi.',
        ];
    }
}
