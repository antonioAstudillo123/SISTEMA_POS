<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoEvento extends Model
{
    protected $table = 'producto_eventos';

    protected $fillable = ['producto_id', 'usuario_id', 'tipo_evento', 'descripcion', 'estado_anterior', 'estado_nuevo'];



    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'id');
    }


    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }
}
