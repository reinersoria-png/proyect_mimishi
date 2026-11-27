<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'categoria_id',
        'subcategoria',
        'sku',
        'nombre',
        'descripcion',
        'marca',
        'presentacion',
        'filtros',
        'precio',
        'estado',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'filtros' => 'array',
        'estado' => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(
            Categoria::class,
            'categoria_id'
        );
    }

    public function inventario()
    {
        return $this->hasOne(Inventario::class, 'producto_id');
    }

    public function pedidoDetalles()
    {
        return $this->hasMany(PedidoDetalle::class, 'producto_id');
    }

    public function promociones()
    {
        return $this->belongsToMany(
            Promocion::class,
            'promocion_productos',
            'producto_id',
            'promocion_id'
        )->withPivot('precio_promocional')
         ->withTimestamps();
    }
}