@extends('layouts.app')

@section('content')
    <h2>Detalle de cancha</h2>

    @if($cancha)
        <p>ID: {{ $cancha['id'] }}</p>
        <p>Nombre: {{ $cancha['nombre'] }}</p>
        <p>Tipo: {{ $cancha['tipo'] }}</p>
        <p>Precio/hora: ${{ number_format($cancha['precioHora']) }}</p>
    @else
        <p>No encontrado</p>
    @endif
@endsection
