<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historial extends Model
{
    protected $table = 'historial';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'accion', 'tabla', 'id_registro', 'campo', 'valor_anterior', 'valor_nuevo', 'detalle', 'creado_en',
    ];

    protected $casts = [
        'id' => 'int',
        'id_registro' => 'int',
    ];
}