@extends('layouts.app')

@section('content')
    <h2>Nueva cancha (simulado)</h2>
    <form>
        <label>Nombre:</label><br>
        <input type="text"><br><br>
        <label>Tipo:</label><br>
        <input type="text"><br><br>
        <label>Precio por hora:</label><br>
        <input type="number"><br><br>
        <button type="button">Guardar (simulado)</button>
    </form>
@endsection
