@extends('layouts.app')

@section('content')
    <h2>Crear reserva (simulado)</h2>
    <form>
        <label>Cancha:</label><br>
        <input type="text"><br><br>
        <label>Fecha:</label><br>
        <input type="date"><br><br>
        <label>Hora:</label><br>
        <input type="time"><br><br>
        <label>Cliente:</label><br>
        <input type="text"><br><br>
        <button type="button">Guardar (simulado)</button>
    </form>
@endsection