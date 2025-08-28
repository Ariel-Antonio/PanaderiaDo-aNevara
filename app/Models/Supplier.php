<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'suppliers';

    protected $fillable = [
        'name',
        'identification_card',
        'telephone',
        'age',
        'gender',
        'date_birth',
        'email',
        'marital_status',
        'address'
    ];
}