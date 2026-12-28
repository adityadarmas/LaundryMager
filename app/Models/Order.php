<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUS_WAITING_COURIER = 'menunggu_kurir';

    public const STATUS_PICKING_UP = 'dijemput_kurir';

    public const STATUS_PROCESSING = 'diproses';

    public const STATUS_READY = 'selesai_cuci';

    public const STATUS_DELIVERING = 'diantar_kurir';

    public const STATUS_COMPLETED = 'selesai';

    public const STATUS_CANCELLED = 'dibatalkan';

    protected $fillable = [
        'order_code',
        'branch_id',
        'created_by',
        'assigned_courier_id',
        'contact_message_id',
        'customer_name',
        'customer_phone',
        'pickup_address',
        'pickup_latitude',
        'pickup_longitude',
        'distance_km',
        'service_type',
        'status',
        'price_per_kg',
        'price_per_cm2',
        'delivery_fee',
        'discount_amount',
        'promo_code',
        'estimated_weight_kg',
        'estimated_area_cm2',
        'estimated_total',
        'actual_weight_kg',
        'actual_carpet_length_cm',
        'actual_carpet_width_cm',
        'actual_area_cm2',
        'actual_subtotal',
        'actual_total',
        'measurement_notes',
        'pickup_deadline_minutes',
        'accepted_at',
        'pickup_deadline_at',
        'measured_at',
        'laundry_ready_at',
        'out_for_delivery_at',
        'delivered_at',
        'received_by_name',
        'delivery_note',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'pickup_latitude' => 'float',
            'pickup_longitude' => 'float',
            'distance_km' => 'float',
            'price_per_kg' => 'float',
            'price_per_cm2' => 'float',
            'delivery_fee' => 'float',
            'discount_amount' => 'float',
            'estimated_weight_kg' => 'float',
            'estimated_area_cm2' => 'float',
            'estimated_total' => 'float',
            'actual_weight_kg' => 'float',
            'actual_carpet_length_cm' => 'float',
            'actual_carpet_width_cm' => 'float',
            'actual_area_cm2' => 'float',
            'actual_subtotal' => 'float',
            'actual_total' => 'float',
            'pickup_deadline_minutes' => 'integer',
            'accepted_at' => 'datetime',
            'pickup_deadline_at' => 'datetime',
            'measured_at' => 'datetime',
            'laundry_ready_at' => 'datetime',
            'out_for_delivery_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_courier_id');
    }

    public function contactMessage(): BelongsTo
    {
        return $this->belongsTo(ContactMessage::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(OrderNotification::class);
    }

    public static function generateCode(): string
    {
        return 'LM-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_WAITING_COURIER => 'Menunggu Kurir',
            self::STATUS_PICKING_UP => 'Dijemput Kurir',
            self::STATUS_PROCESSING => 'Sedang Dicuci',
            self::STATUS_READY => 'Cucian Selesai',
            self::STATUS_DELIVERING => 'Diantar Kurir',
            self::STATUS_COMPLETED => 'Selesai Diterima',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_WAITING_COURIER => 'bg-knoll-blush border-knoll-charcoal/25 text-knoll-charcoal',
            self::STATUS_PICKING_UP => 'bg-knoll-blue border-knoll-charcoal/25 text-knoll-charcoal',
            self::STATUS_PROCESSING => 'bg-knoll-lavender border-knoll-charcoal/25 text-knoll-charcoal',
            self::STATUS_READY => 'bg-knoll-mint-soft border-knoll-charcoal/25 text-knoll-charcoal',
            self::STATUS_DELIVERING => 'bg-knoll-blue-hover border-knoll-charcoal/25 text-knoll-charcoal',
            self::STATUS_COMPLETED => 'bg-knoll-mint border-knoll-charcoal/30 text-knoll-charcoal',
            self::STATUS_CANCELLED => 'bg-red-50 border-red-300 text-red-800',
            default => 'bg-white border-knoll-charcoal/20 text-knoll-ink',
        };
    }

    public function serviceLabel(): string
    {
        return match ($this->service_type) {
            'baju' => 'Cuci Baju (kg)',
            'karpet' => 'Cuci Karpet (cm2)',
            'keduanya' => 'Baju & Karpet',
            default => ucfirst($this->service_type),
        };
    }

    public function finalAmount(): float
    {
        return $this->actual_total > 0 ? $this->actual_total : $this->estimated_total;
    }

    public function customerWhatsappNumber(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->customer_phone);

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }

    public function isPickupOverdue(): bool
    {
        return $this->status === self::STATUS_PICKING_UP
            && $this->pickup_deadline_at !== null
            && now()->greaterThan($this->pickup_deadline_at);
    }

    public function receiptMessageText(): string
    {
        $lines = [
            'NOTA '.strtoupper($this->branch?->name ?? 'LAUNDRY MAGER'),
            'No. Order: '.$this->order_code,
            'Pelanggan: '.$this->customer_name,
            'Layanan: '.$this->serviceLabel(),
            'Status: '.$this->statusLabel(),
            '--------------------------------',
        ];

        if ($this->actual_weight_kg > 0) {
            $lines[] = sprintf(
                'Baju: %s kg x Rp %s',
                number_format($this->actual_weight_kg, 2, ',', '.'),
                number_format($this->price_per_kg, 0, ',', '.')
            );
        }

        if ($this->actual_area_cm2 > 0) {
            $lines[] = sprintf(
                'Karpet: %s x %s cm (%s cm2)',
                rtrim(rtrim(number_format($this->actual_carpet_length_cm, 1, ',', '.'), '0'), ','),
                rtrim(rtrim(number_format($this->actual_carpet_width_cm, 1, ',', '.'), '0'), ','),
                number_format($this->actual_area_cm2, 0, ',', '.')
            );
        }

        $lines[] = 'Ongkir jemput-antar: Rp '.number_format($this->delivery_fee, 0, ',', '.');

        if ($this->discount_amount > 0) {
            $lines[] = 'Diskon: -Rp '.number_format($this->discount_amount, 0, ',', '.');
        }

        $lines[] = '--------------------------------';
        $lines[] = 'TOTAL: Rp '.number_format($this->finalAmount(), 0, ',', '.');

        if ($this->measurement_notes) {
            $lines[] = 'Catatan: '.$this->measurement_notes;
        }

        $lines[] = '';
        $lines[] = 'Terima kasih telah memakai Laundry Mager.';

        return implode("\n", $lines);
    }
}
