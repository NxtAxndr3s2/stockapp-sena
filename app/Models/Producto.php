<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Subcategoria;
use App\Models\Entrada;
use App\Models\Salida;
use App\Models\Movimiento;
use App\Models\CarritoItem;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'referencia',
        'subcategoria_id',
        'stock_actual',
        'stock_minimo',
        'precio_compra',
        'precio_venta',
        'estado'
    ];

    public function subcategoria()
    {
        return $this->belongsTo(Subcategoria::class);
    }

    public function entradas()
    {
        return $this->belongsToMany(Entrada::class, 'entrada_producto')
                    ->withPivot('cantidad', 'precio_unitario');
    }

    public function salidas()
    {
        return $this->belongsToMany(Salida::class, 'salida_producto')
                    ->withPivot('cantidad', 'precio_unitario');
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    public function carritoItems()
    {
        return $this->hasMany(CarritoItem::class);
    }

    public function scopeStockCritico($query)
    {
        return $query->whereColumn('stock_actual', '<', 'stock_minimo');
    }
}
