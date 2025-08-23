<?php

namespace App\Exports;

use App\Models\Poduction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Productions implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Poduction::select([
            'name',
            'description',
            'categories',
            'price',
            'unit_measurement',
            'creation_date',
            'expiration_date',
            'Recipe_id'
        ])->get();
    }
    public function headings(): array
    {
        return [
            'Nombre',
            'Descripción',
            'Categorías',
            'Precio',
            'Unidad de Medida',
            'Fecha de Creación',
            'Fecha de Expiración',
            'Receta'
        ];
    }
}
