<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zona extends Model
{
    protected $table = 'zona';
    protected $primaryKey = 'id_zona';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'descripcion', 'estado', 'id_cliente', 'id_cobrador', 'nombre_foto', 'ruta_foto', 'foto', 'creado_en',
    ];

    protected $casts = [
        'id_zona' => 'int',
        'id_cliente' => 'int',
        'id_cobrador' => 'int',
        'estado' => 'string',
    ];
}