<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Carrer
 *
 * @property $id
 * @property $name
 * @property $code
 * @property $students_id
 * @property $created_at
 * @property $updated_at
 *
 * @property Student $student
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Carrer extends Model
{
    

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'code', 'students_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function student()
    {
        return $this->belongsTo(\App\Models\Student::class, 'students_id', 'id');
    }
    

}
