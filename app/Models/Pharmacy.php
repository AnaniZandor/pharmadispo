<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pharmacy extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'phone',
        'email',
        'address',
        'latitude',
        'longitude',
        'city',
        'district',
        'is_active',
        'is_verified',
        'logo_path',
    ];

    protected function casts(): array
    {
        return [
            'latitude'    => 'decimal:7',
            'longitude'   => 'decimal:7',
            'is_active'   => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid();
            }
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stocks()
    {
        return $this->hasMany(PharmacyStock::class);
    }

    public function medicines()
    {
        return $this->belongsToMany(Medicine::class, 'pharmacy_stocks')
                    ->withPivot('quantity', 'unit_price', 'is_available')
                    ->withTimestamps();
    }

    public function dutySchedules()
    {
        return $this->hasMany(OnDutySchedule::class);
    }

    public function dutyZones()
    {
        return $this->belongsToMany(DutyZone::class, 'pharmacy_duty_zones');
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class);
    }

    // Helpers
    public function isOnDutyToday(): bool
    {
        return $this->dutySchedules()
                    ->whereDate('duty_date', today())
                    ->where('is_confirmed', true)
                    ->exists();
    }
}