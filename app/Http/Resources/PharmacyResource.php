<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PharmacyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'slug'         => $this->slug,
            'phone'        => $this->phone,
            'email'        => $this->email,
            'address'      => $this->address,
            'location'     => [
                'latitude'  => (float) $this->latitude,
                'longitude' => (float) $this->longitude,
            ],
            'city'         => $this->city,
            'district'     => $this->district,
            'is_active'    => $this->is_active,
            'is_verified'  => $this->is_verified,
            'logo'         => $this->logo_path,
            'on_duty_today'=> $this->isOnDutyToday(),
            'created_at'   => $this->created_at->format('d/m/Y'),
        ];
    }
}