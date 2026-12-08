<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'numero_rifa',
    ];

    protected function casts(): array
    {
        return ['numero_rifa' => 'integer'];
    }
}
