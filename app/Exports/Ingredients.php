<?php

namespace App\Exports;

use App\Models\Ingredient;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Ingredients implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Ingredient::all([
            'name',
            'expiration_date',
            'categories',
            'unit_measurement',
            'amount',
            'raw_material_id',
            'recipe_id'
        ]);
    }
    public function headings(): array
    {
        return [
            'Nombre',
            'Fecha de Vencimiento',
            'Categorías',
            'Unidad de Medida',
            'Cantidad',
            'Materia Prima',
            'Receta'
        ];
    }
}
