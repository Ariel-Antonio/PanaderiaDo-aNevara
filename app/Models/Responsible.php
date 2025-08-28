<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Responsible extends Model
{
    use HasFactory;

    protected $table = 'responsibles';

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