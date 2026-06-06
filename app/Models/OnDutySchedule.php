<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OnDutySchedule extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'pharmacy_id',
        'duty_date',
        'open_time',
        'close_time',
        'is_24h',
        'is_confirmed',
    ];

    protected function casts(): array
    {
        return [
            'duty_date'    => 'date',
            'is_24h'       => 'boolean',
            'is_confirmed' => 'boolean',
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
    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    // Helpers
    public function isToday(): bool
    {
        return $this->duty_date->isToday();
    }

    public function isUpcoming(): bool
    {
        return $this->duty_date->isFuture();
    }

    public function getHoursLabel(): string
    {
        if ($this->is_24h) {
            return 'Ouvert 24h/24';
        }

        return $this->open_time . ' - ' . $this->close_time;
    }
}