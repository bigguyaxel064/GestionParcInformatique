<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateBiensRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'marque' => ['required', 'min:2'],
            'modele' => ['required', 'min:3'],
            'modele_ram'=> ['nullable'],
            'num_serie' => ['required'],
            'capacite_ram' => ['nullable'],
            'annee' => ['nullable'],
            'taille' => ['nullable'],
            'type_disque_dur' => ['nullable'],
            'type_licence_w' => ['nullable'],
            'quantite' => ['nullable'],
            'multifonction' => ['nullable'],
            'couleur_imp' => ['nullable'],
            'type_bien_id'=> 'nullable'
        ];
    }
}
