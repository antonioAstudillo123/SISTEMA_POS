<?php


namespace App\Application\Venta\Services\Reportes;

use App\Application\Venta\Repositories\VentaRepository;


class CalcularTicketPromedio
{

    public function __construct(private VentaRepository $ventaRepository) {}



    public function ejecutar(?string $fechaInicio, ?string $fechaFin)
    {

        $query = $this->ventaRepository->queryBase();

        $fechas = $fechaInicio && $fechaFin;



        if ($fechas) {
            $query->whereDate('created_at', '>=', $fechaInicio)
                ->whereDate('created_at', '<=', $fechaFin);
        }

        return $this->ventaRepository->obtenerTicketPromedio($query);
    }
}
