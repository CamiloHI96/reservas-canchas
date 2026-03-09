@extends('layouts.app')

@section('content')
    <h2>Detalle de reserva</h2>

    @if($reserva)
        <p>ID: {{ $reserva['id'] }}</p>
        <p>Cancha: {{ $reserva['cancha'] }}</p>
        <p>Fecha: {{ $reserva['fecha'] }}</p>
        <p>Hora: {{ $reserva['hora'] }}</p>
        <p>Cliente: {{ $reserva['cliente'] }}</p>
    @else
        <p>No encontrado</p>
    @endif
@endsection
