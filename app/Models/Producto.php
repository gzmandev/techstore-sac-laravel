<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    /** Con este stock (o menos) se muestra la alerta de "stock bajo". */
    public const STOCK_MINIMO = 5;

    protected $table = 'productos';

    protected $fillable = [
        'codigo',
        'nombre',
        'categoria',
        'precio',
        'stock',
        'estado',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock'  => 'integer',
    ];

    /** ¿El stock está en el nivel de alerta (incluye agotado)? */
    public function tieneStockBajo(): bool
    {
        return $this->stock <= self::STOCK_MINIMO;
    }

    /** Búsqueda simple por código, nombre o categoría. */
    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        if (blank($termino)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($termino) {
            $q->where('codigo', 'like', "%{$termino}%")
              ->orWhere('nombre', 'like', "%{$termino}%")
              ->orWhere('categoria', 'like', "%{$termino}%");
        });
    }
}
