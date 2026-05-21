<?php

namespace App\Models;

use App\Models\Venta;
use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $table = 'cajas';

    protected $fillable = [
        'monto_inicial',
        'fecha_apertura',
        'fecha_cierre',
        'estatus',
        'observaciones_apertura',
        'observaciones_cierre'
    ];



    /**
     * BLOQUE DE METODOS DE RELACIONES 
     * 
     */


    //Una caja tiene muchas vences 
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'caja_id', 'id');
    }
}
