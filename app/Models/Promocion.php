<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
    protected $table = 'promociones';

    protected $fillable = [
        'nombre',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'estado' => 'boolean',
    ];

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'promocion_productos', 'promocion_id', 'producto_id')
            ->withPivot('precio_promocional')
            ->withTimestamps();
    }
}
