<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'code',
        'title',
        'description',
        'discount_type',
        'discount_value',
        'applies_to',
        'min_order_amount',
        'valid_until',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'float',
            'min_order_amount' => 'float',
            'valid_until' => 'date',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('valid_until')
                    ->orWhereDate('valid_until', '>=', now()->toDateString());
            })
            ->orderBy('sort_order')
            ->orderByDesc('id');
    }

    public function formattedValue(): string
    {
        return match ($this->discount_type) {
            'percentage' => rtrim(rtrim(number_format($this->discount_value, 2, ',', '.'), '0'), ',').'%',
            'fixed' => 'Rp '.number_format($this->discount_value, 0, ',', '.'),
            'free_delivery' => 'Gratis Ongkir',
            default => '',
        };
    }

    public function appliesToLabel(): string
    {
        return match ($this->applies_to) {
            'baju' => 'Cuci Baju',
            'karpet' => 'Cuci Karpet',
            'ongkir' => 'Jemput Antar',
            default => 'Semua Layanan',
        };
    }
}
