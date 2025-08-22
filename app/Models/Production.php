<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $table = 'productions';

    protected $fillable = [
        'name',
        'quanty_produced',
        'datetime',
        'responsible_id',
        'product_id'
    ];

    public function responsible()
    {
        return $this->belongsTo(Responsible::class, 'responsible_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}