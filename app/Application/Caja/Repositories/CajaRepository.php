<?php

namespace App\Application\Caja\Repositories;

use App\Models\Caja;


class CajaRepository
{

    public function __construct(private Caja $modelo) {}



    public function obtenerCajaAbierta(): ?Caja
    {
        return  $this->modelo->where('estatus', 'ABIERTA')->first();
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


        $query->when($fechaInicio, function ($query) use ($fechaInicio) {
            $query->whereDate('fecha_apertura', '>=', $fechaInicio);
        });


        $query->when($fechaFin, function ($query) use ($fechaFin) {
            $query->whereDate('fecha_cierre', '<=', $fechaFin);
        });


        $query->where('estatus', 'CERRADA');


        return $query->paginate($porPagina);
    }
}
