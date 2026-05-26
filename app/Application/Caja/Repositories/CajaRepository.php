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


        $caja->update(
            $data
        );

        return $caja;
    }



    public function buscarCaja(int $id): ?Caja
    {
        return $this->modelo->find($id);
    }
}
