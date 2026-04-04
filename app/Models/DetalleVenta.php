<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $table = 'detalle_ventas';

    protected $fillable = ['venta_id', 'producto_id', 'precio_unitario', 'cantidad', 'nombre_producto', 'sku', 'subtotal'];




    /**La relacion entre ventas es uno a muchos. Un DetalleVenta pertenece a una venta */
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id', 'id');
    }



    /**La relacion hacia productos es uno a muchos, un producto puede tener muchos DetalleVenta, pero un DetalleVenta
     * pertenece a un producto
     */

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'id');
    }


    public function calcularSubtotal()
    {
        return $this->cantidad * $this->precio_unitario;
    }
}
