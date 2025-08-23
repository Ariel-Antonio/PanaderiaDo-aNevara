<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255|min:3',
            'quanty_produced'  => 'required|string|max:255|min:1',
            'datetime'         => 'required|date',
            'responsible_id'   => 'required',
            'product_id'       => 'required'
        ];
    }

    public function messages()
    {
        return [
            'name.required'              => 'El nombre es obligatorio.',
            'name.string'                => 'El nombre debe ser una cadena de texto.',
            'name.max'                   => 'El nombre no debe exceder 255 caracteres.',
            'name.min'                   => 'El nombre debe tener al menos 3 caracteres.',
            'quanty_produced.string'     => 'La cantidad producida debe ser una cadena de texto.',
            'quanty_produced.max'        => 'La cantidad producida no debe exceder 255 caracteres.',
            'quanty_produced.min'        => 'La cantidad producida debe tener al menos 1 carácter.',
            'datetime.required'          => 'La fecha es obligatoria.',
            'datetime.date'              => 'La fecha debe ser una fecha válida.',
            'responsible_id.required'    => 'El responsable es obligatorio.',
            'product_id.required'        => 'El producto es obligatorio.'
        ];
    }

}