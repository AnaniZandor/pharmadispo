<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PharmacyStockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'medicine'     => $this->whenLoaded('medicine', function () {
                return [
                    'id'     => $this->medicine->id,
                    'name'   => $this->medicine->name,
                    'dci'    => $this->medicine->dci,
                    'dosage' => $this->medicine->dosage,
                    'form'   => $this->medicine->form,
                ];
            }),
            'quantity'     => $this->quantity,
            'unit_price'   => (float) $this->unit_price,
            'price_label'  => number_format($this->unit_price, 0, '.', ' ') . ' FCFA',
            'expiry_date'  => $this->expiry_date?->format('d/m/Y'),
            'is_available' => $this->is_available,
            'is_expired'   => $this->isExpired(),
            'is_low_stock' => $this->isLowStock(),
            'last_updated' => $this->last_updated?->format('d/m/Y H:i'),
        ];
    }
}