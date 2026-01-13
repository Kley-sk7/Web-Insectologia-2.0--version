<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImagenMorfologica extends Model
{
    use HasFactory;

    // ESPECIFICAR EL NOMBRE EXACTO DE LA TABLA
    protected $table = 'imagenes_morfologicas';

    public $timestamps = false;

    protected $fillable = [
        'especie_id',
        'tipo_imagen', 
        'ruta_imagen',
        'descripcion'
    ];

    public function especie()
    {
        return $this->belongsTo(Especie::class);
    }
}