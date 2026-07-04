<?php

namespace App\Application\Caja\Repositories;

use App\Models\Caja;
use Illuminate\Database\Eloquent\Builder;


class CajaRepository
{

    public function __construct(private Caja $modelo) {}


    public function queryBase()
    {
        return $this->modelo->query();
    }



    public function obtenerCajaAbierta(): ?Caja
    {
        return  $this->modelo->where('estatus', 'ABIERTA')->first();
    }


    public function obtenerDiferenciaCajasCerradas()
    {
        return $this->queryBase()->where('estatus', 'CERRADA')->sum('diferencia');
    }



    public function crear(array $data): Caja
    {
        return $this->modelo->create($data);
    }


    public function actualizar(array $data, int $cajaId): ?Caja
    {

        $caja = $this->buscarCaja($cajaId);

        if (is_null($caja)) {
            return null;
        }


        $result =  $caja->update(
            $data
        );

        return $result ? $caja : null;
    }



    public function buscarCaja(int $id): ?Caja
    {
        return $this->modelo->find($id);
    }


    public function obtenerCortesCerradosPaginados(?string $fechaInicio, ?string $fechaFin, int $porPagina = 10)
    {

        $query = $this->modelo->query();
        $query =  $this->filtrosFecha($query, $fechaInicio, $fechaFin);
        $query->where('estatus', 'CERRADA');

        return $query->paginate($porPagina);
    }



    public function obtenerResumenHistorialCortes(?string $fechaInicio, ?string $fechaFin)
    {

        $query = $this->modelo->query()
            ->selectRaw('COUNT(*) as cortes_cerrados')
            ->selectRaw('SUM(monto_final_esperado) as total_esperado')
            ->selectRaw('SUM(conteo_fisico) AS total_contado')
            ->selectRaw('SUM(diferencia) AS diferencia_acumulada');

        $query =  $this->filtrosFecha($query, $fechaInicio, $fechaFin);
        $query->where('estatus', 'CERRADA');

        return $query->first();
    }


    public function obtenerCajaConUsuario(int $id)
    {
        return $this->modelo
            ->with([
                'usuarioApertura:id,name',
                'usuarioCierre:id,name'
            ])
            ->find($id);
    }



    public function calcularTotalVentaCajaActual(Builder $query)
    {
        return $query->sum('v.total');
    }


    private function filtrosFecha(Builder $query, ?string $fechaInicio, ?string $fechaFin)
    {
        $query->when($fechaInicio, function ($query) use ($fechaInicio) {
            $query->whereDate('fecha_apertura', '>=', $fechaInicio);
        });


        $query->when($fechaFin, function ($query) use ($fechaFin) {
            $query->whereDate('fecha_cierre', '<=', $fechaFin);
        });

        return $query;
    }
}
