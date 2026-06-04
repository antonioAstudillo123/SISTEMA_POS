<?php

namespace App\Models;

use App\Models\Venta;
use Database\Factories\CajaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Caja extends Model
{

    use HasFactory;

    protected $table = 'cajas';

    protected $fillable = [
        'monto_inicial',
        'monto_final_esperado',
        'conteo_fisico',
        'diferencia',
        'fecha_apertura',
        'fecha_cierre',
        'estatus',
        'observaciones_apertura',
        'observaciones_cierre',
        'usuario_apertura_id',
        'usuario_cierre_id',
    ];


    protected static function newFactory()
    {
        return CajaFactory::new();
    }



    /**
     * BLOQUE DE METODOS DE RELACIONES 
     * 
     */


    //Una caja tiene muchas vences 
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'caja_id', 'id');
    }



    public function usuarioApertura(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_apertura_id');
    }

    public function usuarioCierre(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_cierre_id');
    }
}
