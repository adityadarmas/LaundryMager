<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasAnyRole('owner', 'admin_cabang');
    }

    public function rules(): array
    {
        $promotion = $this->route('promotion');

        return [
            'code' => [
                'required',
                'string',
                'max:40',
                'alpha_dash:ascii',
                Rule::unique('promotions', 'code')->ignore($promotion?->id),
            ],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:500'],
            'discount_type' => ['required', 'in:percentage,fixed,free_delivery'],
            'discount_value' => [
                'required',
                'numeric',
                'min:0',
                Rule::when(
                    $this->input('discount_type') === 'percentage',
                    ['max:100'],
                    ['max:10000000']
                ),
            ],
            'applies_to' => ['required', 'in:all,baju,karpet,ongkir'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'valid_until' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge([
                'code' => strtoupper(trim((string) $this->input('code'))),
            ]);
        }

        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'min_order_amount' => $this->input('min_order_amount', 0) ?: 0,
            'sort_order' => $this->input('sort_order', 0) ?: 0,
        ]);
    }
}
