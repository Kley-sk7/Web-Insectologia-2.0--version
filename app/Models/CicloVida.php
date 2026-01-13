<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CicloVida extends Model
{
    use HasFactory;

    protected $table = 'ciclos_vida';

    // ✅ AGREGAR ESTA LÍNEA para desactivar timestamps automáticos
    public $timestamps = false;

    protected $fillable = [
        'especie_id',
        'etapa',
        'ruta_imagen',
        'alimentacion', 
        'habitat',
        'metodos_control',
        'detalle_control'
    ];

    protected $casts = [
        'metodos_control' => 'array'
    ];

    public function especie()
    {
        return $this->belongsTo(Especie::class);
    }
}