<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                     => $this->id,
            'name'                   => $this->name,
            'generic_name'           => $this->generic_name,
            'dci'                    => $this->dci,
            'dosage'                 => $this->dosage,
            'form'                   => $this->form,
            'form_label'             => $this->getFormLabel(),
            'laboratory'             => $this->laboratory,
            'barcode'                => $this->barcode,
            'description'            => $this->description,
            'requires_prescription'  => $this->requires_prescription,
            'categories'             => $this->whenLoaded('categories', function () {
                return $this->categories->map(fn($cat) => [
                    'id'    => $cat->id,
                    'name'  => $cat->name,
                    'color' => $cat->color,
                ]);
            }),
            'created_at'             => $this->created_at->format('d/m/Y'),
        ];
    }

    private function getFormLabel(): string
    {
        return match($this->form) {
            'tablet'    => 'Comprimé',
            'capsule'   => 'Gélule',
            'syrup'     => 'Sirop',
            'injection' => 'Injectable',
            'cream'     => 'Crème',
            'drops'     => 'Gouttes',
            default     => 'Autre',
        };
    }
}