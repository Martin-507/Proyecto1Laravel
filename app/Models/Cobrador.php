<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cobrador extends Model
{
    protected $table = 'cobrador';
    protected $primaryKey = 'id_cobrador';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'estado', 'nombre_foto', 'ruta_foto', 'foto', 'creado_en',
    ];

    protected $casts = [
        'id_cobrador' => 'int',
        'estado' => 'string',
    ];
}