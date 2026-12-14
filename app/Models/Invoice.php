<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFactory;

    public const PAYMENT_META = [
        'unpaid' => ['label' => 'Belum Dibayar', 'tone' => 'warning'],
        'paid' => ['label' => 'Lunas', 'tone' => 'success'],
        'cancelled' => ['label' => 'Dibatalkan', 'tone' => 'danger'],
    ];

    protected $fillable = [
        'invoice_number',
        'order_id',
        'issued_at',
        'due_date',
        'subtotal',
        'service_fee',
        'total_amount',
        'payment_status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'subtotal' => 'integer',
            'service_fee' => 'integer',
            'total_amount' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_META[$this->payment_status]['label'] ?? ucfirst($this->payment_status);
    }

    public function getPaymentToneAttribute(): string
    {
        return self::PAYMENT_META[$this->payment_status]['tone'] ?? 'info';
    }
}
