<?php

namespace App\Http\Controllers;

class BookingController extends Controller
{
    private array $reservas = [
        ['id' => 101, 'cancha' => 'Tenis A', 'fecha' => '2026-03-05', 'hora' => '18:00', 'cliente' => 'Luis'],
        ['id' => 102, 'cancha' => 'Fútbol 5', 'fecha' => '2026-03-06', 'hora' => '20:00', 'cliente' => 'Ana'],
    ];

    public function index()
    {
        return view('bookings.index', ['reservas' => $this->reservas]);
    }

    public function create()
    {
        return view('bookings.create');
    }

    public function show($id)
    {
        $reserva = collect($this->reservas)->firstWhere('id', (int) $id);
        return view('bookings.show', ['reserva' => $reserva]);
    }
}