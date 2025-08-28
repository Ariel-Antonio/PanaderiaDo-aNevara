<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RawMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Name' => 'required|string|max:255',
            'unit_measurement' => 'required|string|max:255|min:1',
            'Date_adquisition' => 'required|date',
            'amount' => 'required|integer|min:1',
            'supplier_id' => 'required',
            'responsible_id' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'Name.required' => 'El nombre es obligatorio.',
            'Name.string' => 'El nombre debe ser una cadena de texto.',
            'Name.max' => 'El nombre no debe exceder 255 caracteres.',
            'unit_measurement.required' => 'La unidad de medida es obligatoria.',
            'unit_measurement.string' => 'La unidad de medida debe ser una cadena de texto.',
            'unit_measurement.max' => 'La unidad de medida no debe exceder 255 caracteres.',
            'unit_measurement.min' => 'La unidad de medida debe tener al menos 1 carácter.',
            'date_adquisition.required' => 'La fecha de adquisición es obligatoria.',
            'date_adquisition.date' => 'La fecha de adquisición debe ser una fecha válida.',
            'amount.required' => 'La cantidad es obligatoria.',
            'amount.integer' => 'La cantidad debe ser un número entero.',
            'amount.min' => 'La cantidad debe ser al menos 1.',
            'supplier_id.required' => 'El proveedor es obligatorio.',
            'responsible_id.required' => 'El responsable es obligatorio.',
            'responsible_id.integer' => 'El responsable debe ser un número entero.'
        ];
    }
}