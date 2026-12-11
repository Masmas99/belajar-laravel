<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const TYPE_GENERAL = 'general';
    public const TYPE_DINE_IN = 'dine_in';
    public const TYPE_PICKUP = 'pickup';
    public const TYPE_DELIVERY = 'delivery';

    public const PAYMENT_QRIS = 'qris';
    public const PAYMENT_COD = 'cod';
    public const PAYMENT_CASHIER = 'cashier';

    public const STATUS_PENDING = 'pending';
    public const STATUS_PREPARING = 'preparing';
    public const STATUS_READY = 'ready';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'order_code',
        'order_type',
        'payment_method',
        'table_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'delivery_address',
        'notes',
        'delivery_fee',
        'total_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'delivery_fee' => 'integer',
            'total_amount' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->order_type) {
            self::TYPE_GENERAL => 'Pesanan Umum',
            self::TYPE_DINE_IN => $this->table_number ? 'Meja '.$this->table_number : 'Di Meja',
            self::TYPE_PICKUP => 'Ambil Sendiri',
            self::TYPE_DELIVERY => 'Pesan Antar',
            default => $this->order_type,
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            self::PAYMENT_QRIS => 'QRIS',
            self::PAYMENT_COD => 'COD (Bayar di Tempat)',
            self::PAYMENT_CASHIER => 'Bayar di Kasir',
            default => $this->payment_method ?? 'COD (Bayar di Tempat)',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_PREPARING => 'Diproses',
            self::STATUS_READY => 'Siap',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => $this->status,
        };
    }
}
