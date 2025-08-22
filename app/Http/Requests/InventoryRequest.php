<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255|min:10',
            'description'     => 'required|string|max:255|min:10',
            'purchase_date'   => 'required|date',
            'datetime'         => 'required|date',
            'type'             => 'required|string|max:255|min:3',
            'amount'           => 'required|integer|min:1',
            'raw_material_id'  => 'required',
            'product_id'       => 'required',
            'supplier_id'      => 'required',
            'responsible_id'   => 'required'
        ];
    }

    public function messages()
    {
        return [
            'name.required'            => 'El nombre es obligatorio.',
            'name.string'              => 'El nombre debe ser una cadena de texto.',
            'name.max'                 => 'El nombre no debe exceder 255 caracteres.',
            'name.min'                 => 'El nombre debe tener al menos 10 caracteres.',
            'description.required'     => 'La descripción es obligatoria.',
            'description.string'       => 'La descripción debe ser una cadena de texto.',
            'description.max'          => 'La descripción no debe exceder 255 caracteres.',
            'description.min'          => 'La descripción debe tener al menos 10 caracteres.',
            'purchase_date.required'   => 'La fecha de compra es obligatoria.',
            'purchase_date.date'       => 'La fecha de compra debe ser una fecha válida.',
            'Datetime.required'         => 'La fecha es obligatoria.',
            'Datetime.date'             => 'La fecha debe ser una fecha válida.',
            'Type.required'             => 'El tipo es obligatorio.',
            'Type.string'               => 'El tipo debe ser una cadena de texto.',
            'Type.max'                  => 'El tipo no debe exceder 255 caracteres.',
            'Type.min'                  => 'El tipo debe tener al menos 3 caracteres.',
            'amount.required'           => 'La cantidad es obligatoria.',
            'amount.integer'            => 'La cantidad debe ser un número entero.',
            'amount.min'                => 'La cantidad debe ser al menos 1.',
            'raw_material_id.required'  => 'El material prima es obligatorio.',
            'product_id.required'       => 'El producto es obligatorio.',
            'supplier_id.required'      => 'El proveedor es obligatorio.',
            'responsible_id.required'   => 'El responsable es obligatorio.'
        ];
    }
}