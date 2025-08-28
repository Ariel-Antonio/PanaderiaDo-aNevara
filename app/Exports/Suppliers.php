<?php

namespace App\Exports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Suppliers implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Supplier::select([
            'name',
            'identification_card',
            'telephone',
            'age',
            'date_birth',
            'gender',
            'email',
            'marital_status',
            'address'
            
        ]) ->get();
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Cedula',
            'Teléfono',
            'Edad',
            'Fecha de Nacimiento',
            'Correo Electrónico',
            'Estado Civil',
            'Dirección'
        ];
    }
    
}
