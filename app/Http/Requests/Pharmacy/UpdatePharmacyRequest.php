<?php

namespace App\Http\Requests\Pharmacy;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdatePharmacyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPharmacist() || $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'      => 'sometimes|string|max:255',
            'phone'     => 'sometimes|string|max:20',
            'email'     => 'sometimes|email|max:255',
            'address'   => 'sometimes|string|max:500',
            'latitude'  => 'sometimes|numeric|between:-90,90',
            'longitude' => 'sometimes|numeric|between:-180,180',
            'city'      => 'sometimes|string|max:100',
            'district'  => 'sometimes|string|max:100',
            'logo_path' => 'sometimes|string|nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'name.max'           => 'Le nom ne peut pas dépasser 255 caractères.',
            'email.email'        => 'L\'email n\'est pas valide.',
            'latitude.numeric'   => 'La latitude doit être un nombre.',
            'latitude.between'   => 'La latitude doit être entre -90 et 90.',
            'longitude.numeric'  => 'La longitude doit être un nombre.',
            'longitude.between'  => 'La longitude doit être entre -180 et 180.',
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