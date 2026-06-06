<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OnDutyScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'pharmacy'     => $this->whenLoaded('pharmacy', function () {
                return [
                    'id'       => $this->pharmacy->id,
                    'name'     => $this->pharmacy->name,
                    'address'  => $this->pharmacy->address,
                    'phone'    => $this->pharmacy->phone,
                    'location' => [
                        'latitude'  => (float) $this->pharmacy->latitude,
                        'longitude' => (float) $this->pharmacy->longitude,
                    ],
                ];
            }),
            'duty_date'    => $this->duty_date->format('d/m/Y'),
            'is_24h'       => $this->is_24h,
            'hours'        => $this->getHoursLabel(),
            'is_today'     => $this->isToday(),
            'is_upcoming'  => $this->isUpcoming(),
            'is_confirmed' => $this->is_confirmed,
        ];
    }
}