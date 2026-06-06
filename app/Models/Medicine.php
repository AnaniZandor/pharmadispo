<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Medicine extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'generic_name',
        'dci',
        'dosage',
        'form',
        'laboratory',
        'barcode',
        'description',
        'requires_prescription',
    ];

    protected function casts(): array
    {
        return [
            'requires_prescription' => 'boolean',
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
    }

    // Relations
    public function categories()
    {
        return $this->belongsToMany(
            MedicineCategory::class,
            'medicine_category',
            'medicine_id',
            'category_id'
        );
    }

    public function stocks()
    {
        return $this->hasMany(PharmacyStock::class);
    }

    public function pharmacies()
    {
        return $this->belongsToMany(Pharmacy::class, 'pharmacy_stocks')
                    ->withPivot('quantity', 'unit_price', 'is_available')
                    ->withTimestamps();
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class);
    }

    // Helpers
    public function isAvailableAt(string $pharmacyId): bool
    {
        return $this->stocks()
                    ->where('pharmacy_id', $pharmacyId)
                    ->where('is_available', true)
                    ->where('quantity', '>', 0)
                    ->exists();
    }
}