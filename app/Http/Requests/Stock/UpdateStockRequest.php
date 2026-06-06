<?php

namespace App\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPharmacist() || $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'quantity'     => 'sometimes|integer|min:0',
            'unit_price'   => 'sometimes|numeric|min:0',
            'expiry_date'  => 'sometimes|date|after:today',
            'is_available' => 'sometimes|boolean',
            'note'         => 'sometimes|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.integer'    => 'La quantité doit être un nombre entier.',
            'quantity.min'        => 'La quantité ne peut pas être négative.',
            'unit_price.numeric'  => 'Le prix doit être un nombre.',
            'unit_price.min'      => 'Le prix ne peut pas être négatif.',
            'expiry_date.date'    => 'La date d\'expiration n\'est pas valide.',
            'expiry_date.after'   => 'La date d\'expiration doit être dans le futur.',
            'note.max'            => 'La note ne peut pas dépasser 500 caractères.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Données invalides.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}