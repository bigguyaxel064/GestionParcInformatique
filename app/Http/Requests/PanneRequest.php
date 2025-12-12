<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PanneRequest extends FormRequest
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
            'description' => 'required|min:5',
            'date_signalement' => 'required',
            'etat'=> 'nullable',
            'bien_id' => 'required|exists:create_biens,id',
            'type_id'=> 'required|exists:type_biens,id',
            'affectation_id'=> 'nullable',
        ];
    }
}
