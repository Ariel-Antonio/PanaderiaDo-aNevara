<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventories';

    protected $fillable = [
        'name',
        'description',
        'purchase_date',
        'datetime',
        'type',
        'amount',
        'raw_material_id',
        'product_id',
        'supplier_id',
        'responsible_id'
    ];

    public function raw_material()
    {
        return $this->belongsTo(RawMaterial::class, 'raw_material_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function responsible()
    {
        return $this->belongsTo(Responsible::class, 'responsible_id');
    }
}
