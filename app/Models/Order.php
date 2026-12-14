<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public const STATUS_META = [
        'pending' => ['label' => 'Menunggu Konfirmasi', 'tone' => 'warning'],
        'confirmed' => ['label' => 'Dikonfirmasi', 'tone' => 'info'],
        'preparing' => ['label' => 'Sedang Dimasak', 'tone' => 'denim'],
        'delivered' => ['label' => 'Dalam Pengiriman', 'tone' => 'info'],
        'completed' => ['label' => 'Selesai', 'tone' => 'success'],
        'cancelled' => ['label' => 'Dibatalkan', 'tone' => 'danger'],
    ];

    protected $fillable = [
        'order_code',
        'customer_id',
        'merchant_id',
        'delivery_date',
        'delivery_time',
        'delivery_address',
        'notes',
        'total_portions',
        'total_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'total_portions' => 'integer',
            'total_amount' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_META[$this->status]['label'] ?? ucfirst($this->status);
    }

    public function getStatusToneAttribute(): string
    {
        return self::STATUS_META[$this->status]['tone'] ?? 'info';
    }
}
