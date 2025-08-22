<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResponsibleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'identification_card' => 'required|string|unique:responsibles,identification_card',
            'telephone' => 'required|string|max:20|min:8',
            'date_birth' => 'required|date',
            'age' => 'required|numeric|min:0|max:120',
            'email' => 'required|email|unique:responsibles,email',
            'marital_status' => 'nullable|string|max:50',
            'address' => 'required|string'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'identification_card.required' => 'La tarjeta de identificación es obligatoria.',
            'identification_card.unique' => 'La tarjeta de identificación ya está en uso.',
            'telephone.required' => 'El teléfono es obligatorio.',
            'telephone.max' => 'El teléfono no puede exceder los 20 caracteres.',
            'telephone.min' => 'El teléfono debe tener al menos 8 caracteres.',
            'date_birth.required' => 'La fecha de nacimiento es obligatoria.',
            'date_birth.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'age.required' => 'La edad es obligatoria.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.unique' => 'El correo electrónico ya está en uso.',
            'address.required' => 'La dirección es obligatoria.',
        ];
    }
}