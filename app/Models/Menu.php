<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    public const FOOD_TYPES = [
        'Nasi Box',
        'Bento Kantor',
        'Makanan Sehat',
        'Prasmanan',
        'Tradisional Nusantara',
        'Snack & Coffee Break',
    ];

    protected $fillable = [
        'merchant_id',
        'name',
        'food_type',
        'description',
        'price',
        'min_portion',
        'photo_path',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'min_portion' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Resolve public URL whether stored under public/images or storage/app/public.
     */
    public function getPhotoUrlAttribute(): string
    {
        if (!$this->photo_path) {
            return asset('images/menu-ayam-bakar.jpg');
        }

        if (str_starts_with($this->photo_path, 'images/')) {
            return asset($this->photo_path);
        }

        return asset('storage/' . ltrim($this->photo_path, '/'));
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
