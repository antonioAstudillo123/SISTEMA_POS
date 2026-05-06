<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoInventario extends Model
{
    protected $table = "movimientos_inventarios";


    /**
     * Un movimiento pertenece a una venta. 
     * 
     * Pueden existir muchos movimientos que pertenecen a una sola venta
     *
     * @return void
     */
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id', 'id');
    }


    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }


    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'id');
    }
}
