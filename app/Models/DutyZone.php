<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DutyZone extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'city',
        'boundaries',
    ];

    protected function casts(): array
    {
        return [
            'boundaries' => 'array',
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
    public function pharmacies()
    {
        return $this->belongsToMany(
            Pharmacy::class,
            'pharmacy_duty_zones',
            'zone_id',
            'pharmacy_id'
        );
    }

    // Helpers
    public function getActivePharmaciesCount(): int
    {
        return $this->pharmacies()
                    ->where('is_active', true)
                    ->where('is_verified', true)
                    ->count();
    }
}