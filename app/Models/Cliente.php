<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'id_cliente';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'documento', 'celular', 'dirección', 'estado', 'nombre_foto', 'ruta_foto', 'foto', 'creado_en',
    ];

    protected $casts = [
        'id_cliente' => 'int',
        'celular' => 'int',
        'estado' => 'string',
    ];
}