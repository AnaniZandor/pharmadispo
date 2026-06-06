<?php

namespace App\Http\Requests\Schedule;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPharmacist() || $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'duty_date'   => 'required|date|after_or_equal:today',
            'open_time'   => 'required_if:is_24h,false|nullable|date_format:H:i',
            'close_time'  => 'required_if:is_24h,false|nullable|date_format:H:i',
            'is_24h'      => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'duty_date.required'        => 'La date de garde est obligatoire.',
            'duty_date.date'            => 'La date de garde n\'est pas valide.',
            'duty_date.after_or_equal'  => 'La date de garde doit être aujourd\'hui ou dans le futur.',
            'open_time.required_if'     => 'L\'heure d\'ouverture est obligatoire si la pharmacie n\'est pas ouverte 24h/24.',
            'open_time.date_format'     => 'L\'heure d\'ouverture doit être au format HH:MM.',
            'close_time.required_if'    => 'L\'heure de fermeture est obligatoire si la pharmacie n\'est pas ouverte 24h/24.',
            'close_time.date_format'    => 'L\'heure de fermeture doit être au format HH:MM.',
            'is_24h.required'           => 'Veuillez préciser si la pharmacie est ouverte 24h/24.',
            'is_24h.boolean'            => 'La valeur 24h/24 doit être vrai ou faux.',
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