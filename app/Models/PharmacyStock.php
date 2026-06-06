<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PharmacyStock extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'pharmacy_id',
        'medicine_id',
        'quantity',
        'unit_price',
        'expiry_date',
        'is_available',
        'last_updated',
    ];

    protected function casts(): array
    {
        return [
            'quantity'     => 'integer',
            'unit_price'   => 'decimal:2',
            'expiry_date'  => 'date',
            'is_available' => 'boolean',
            'last_updated' => 'datetime',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid();
            }
        });

        static::saving(function ($model) {
            $model->last_updated = now();
            if ($model->quantity <= 0) {
                $model->is_available = false;
            }
        });
    }

    // Relations
    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    // Helpers
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function isLowStock(int $threshold = 5): bool
    {
        return $this->quantity <= $threshold && $this->quantity > 0;
    }
}