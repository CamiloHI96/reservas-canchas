@extends('layouts.app')

@section('content')
    <h2>Lista de reservas</h2>

    @foreach($reservas as $reserva)
        <p>
            Reserva #{{ $reserva['id'] }} - {{ $reserva['cliente'] }} -
            <a href="{{ route('bookings.show', ['id' => $reserva['id']]) }}">Ver detalle</a>
        </p>
    @endforeach
@endsection