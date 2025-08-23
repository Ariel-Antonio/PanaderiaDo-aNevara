<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IngredientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'              => 'required|string|max:255',
            'expiration_date'   => 'required|string',
            'Categories'        => 'required|string|max:255|min:3',
            'unit_measurement'  => 'required|string|max:100|min:1',
            'amount'           => 'required|integer|min:1',
            'raw_material_id'   => 'required',
            'supplier_id'      => 'required'
        ];
    }

    public function messages()
    {
        return [
            'name.required'             => 'El nombre es obligatorio.',
            'name.string'               => 'El nombre debe ser una cadena de texto.',
            'name.max'                  => 'El nombre no debe exceder 255 caracteres.',
            'expiration_date.required'  => 'La fecha de expiración es obligatoria.',
            'expiration_date.string'    => 'La fecha de expiración debe ser una cadena de texto.',
            'Categories.required'       => 'La categoría es obligatoria.',
            'Categories.string'         => 'La categoría debe ser una cadena de texto.',
            'Categories.max'            => 'La categoría no debe exceder 255 caracteres.',
            'Categories.min'            => 'La categoría debe tener al menos 3 caracteres.',
            'unit_measurement.required' => 'La unidad de medida es obligatoria.',
            'unit_measurement.string'   => 'La unidad de medida debe ser una cadena de texto.',
            'unit_measurement.max'      => 'La unidad de medida no debe exceder 100 caracteres.',
            'unit_measurement.min'      => 'La unidad de medida debe tener al menos 1 carácter.',
            'amount.required'           => 'La cantidad es obligatoria.',
            'amount.integer'            => 'La cantidad debe ser un número entero.',
            'amount.min'                => 'La cantidad debe ser al menos 1.',
            'raw_material_id.required'  => 'El material prima es obligatorio.',
            'supplier_id.required'      => 'El proveedor es obligatorio.'
        ];
    }
}
