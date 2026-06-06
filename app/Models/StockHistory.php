<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StockHistory extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'pharmacy_id',
        'medicine_id',
        'user_id',
        'action',
        'quantity_before',
        'quantity_after',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'quantity_before' => 'integer',
            'quantity_after'  => 'integer',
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

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helpers
    public function getQuantityDifference(): int
    {
        return $this->quantity_after - $this->quantity_before;
    }

    public function getActionLabel(): string
    {
        return match($this->action) {
            'add'    => 'Ajout de stock',
            'remove' => 'Retrait de stock',
            'adjust' => 'Ajustement manuel',
            'expire' => 'Stock périmé retiré',
            default  => 'Action inconnue',
        };
    }
}