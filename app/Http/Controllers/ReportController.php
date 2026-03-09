<?php

namespace App\Http\Controllers;

class ReportController extends Controller
{
    public function monthly(?string $mes = null)
    {
        $resumen = null;

        if ($mes) {
            $resumen = [
                'mes' => $mes,
                'total_reservas' => 12,
                'total_ingresos' => 680000,
            ];
        }

        return view('reports.monthly', ['mes' => $mes, 'resumen' => $resumen]);
    }
}
