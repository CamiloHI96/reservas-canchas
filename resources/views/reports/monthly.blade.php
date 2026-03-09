@extends('layouts.app')

@section('content')
    <h2>Reporte mensual</h2>

    @if(!$mes)
        <p>Seleccione mes:</p>
        <a href="{{ route('reports.monthly', ['mes' => 'enero']) }}">Enero</a> |
        <a href="{{ route('reports.monthly', ['mes' => 'febrero']) }}">Febrero</a> |
        <a href="{{ route('reports.monthly', ['mes' => 'marzo']) }}">Marzo</a>
    @else
        <p>Mes: {{ $resumen['mes'] }}</p>
        <p>Total reservas: {{ $resumen['total_reservas'] }}</p>
        <p>Total ingresos: ${{ number_format($resumen['total_ingresos']) }}</p>
    @endif
@endsection
