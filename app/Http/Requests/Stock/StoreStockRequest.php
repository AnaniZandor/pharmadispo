<?php

namespace App\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPharmacist() || $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'medicine_id'  => 'required|uuid|exists:medicines,id',
            'quantity'     => 'required|integer|min:0',
            'unit_price'   => 'required|numeric|min:0',
            'expiry_date'  => 'required|date|after:today',
            'is_available' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'medicine_id.required' => 'Le médicament est obligatoire.',
            'medicine_id.uuid'     => 'L\'identifiant du médicament est invalide.',
            'medicine_id.exists'   => 'Ce médicament n\'existe pas dans la base.',
            'quantity.required'    => 'La quantité est obligatoire.',
            'quantity.integer'     => 'La quantité doit être un nombre entier.',
            'quantity.min'         => 'La quantité ne peut pas être négative.',
            'unit_price.required'  => 'Le prix unitaire est obligatoire.',
            'unit_price.numeric'   => 'Le prix doit être un nombre.',
            'unit_price.min'       => 'Le prix ne peut pas être négatif.',
            'expiry_date.required' => 'La date d\'expiration est obligatoire.',
            'expiry_date.date'     => 'La date d\'expiration n\'est pas valide.',
            'expiry_date.after'    => 'La date d\'expiration doit être dans le futur.',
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