<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $fillable = ['usuario_id', 'folio', 'subtotal', 'descuento', 'total', 'monto_recibido', 'cambio', 'metodo_pago'];



    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id', 'id');
    }


    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }
}
