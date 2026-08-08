<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Archivo extends Model
{
    protected $table = 'archivo';
    protected $primaryKey = 'id_archivo';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'tabla', 'id_registro', 'tipo', 'nombre_archivo', 'ruta', 'tamano_bytes', 'creado_en',
    ];

    protected $casts = [
        'id_archivo' => 'int',
        'id_registro' => 'int',
        'tamano_bytes' => 'int',
    ];
}