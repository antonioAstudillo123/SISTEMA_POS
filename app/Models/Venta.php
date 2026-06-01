<?php

namespace App\Models;

use Database\Factories\VentaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Venta extends Model
{

    use HasFactory;


    protected $table = 'ventas';

    protected $fillable = ['usuario_id', 'folio', 'subtotal', 'descuento', 'total', 'monto_recibido', 'cambio', 'metodo_pago'];


    protected static function newFactory()
    {
        return VentaFactory::new();
    }

    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id', 'id');
    }


    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }


    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class, 'venta_id', 'id');
    }


    protected static function booted()
    {
        // El evento 'creating' recibe la instancia del modelo que se va a guardar
        static::creating(function ($venta) {
            // Generamos un folio único antes de que toque la BD
            $venta->folio = 'VNT-' . strtoupper(Str::random(12));
        });
    }



    /**
     * Una venta pertenece a una caja 
     */

    public function caja()
    {
        return $this->belongsTo(Caja::class, 'caja_id', 'id');
    }
}
