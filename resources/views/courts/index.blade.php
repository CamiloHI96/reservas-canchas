@extends('layouts.app')

@section('content')
    <h2>Lista de canchas</h2>

    @foreach($canchas as $cancha)
        <p>
            {{ $cancha['nombre'] }} ({{ $cancha['tipo'] }}) -
            <a href="{{ route('courts.show', ['id' => $cancha['id']]) }}">Ver detalle</a>
        </p>
    @endforeach
@endsection