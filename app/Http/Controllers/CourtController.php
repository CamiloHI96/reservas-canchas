<?php

namespace App\Http\Controllers;

class CourtController extends Controller
{
    private array $canchas = [
        ['id' => 1, 'nombre' => 'Tenis A', 'tipo' => 'Tenis', 'precioHora' => 25000],
        ['id' => 2, 'nombre' => 'Fútbol 5', 'tipo' => 'Fútbol', 'precioHora' => 90000],
        ['id' => 3, 'nombre' => 'Tenis B', 'tipo' => 'Tenis', 'precioHora' => 22000],
    ];

    public function index()
    {
        return view('courts.index', ['canchas' => $this->canchas]);
    }

    public function create()
    {
        return view('courts.create');
    }

    public function show($id)
    {
        $cancha = collect($this->canchas)->firstWhere('id', (int) $id);
        return view('courts.show', ['cancha' => $cancha]);
    }
}
