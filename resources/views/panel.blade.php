@extends('layouts.app')

@section('title', 'Panel Principal')

@section('content')
    <h1>Panel Principal</h1>

    <p>Bienvenido, {{ $usuario }}</p>

    <h2>Opciones del Sistema</h2>

    <ul>
        <li><a href="{{ url('/rifa') }}">Reservar numeros de rifa</a></li>
        <li><a href="{{ url('/buscar') }}">Buscar participantes</a></li>
        <li><a href="{{ url('/subir_comprobante') }}">Subir comprobante</a></li>
        <li><a href="{{ url('/archivos') }}">Ver comprobantes</a></li>
        <li><a href="{{ url('/salir') }}">Cerrar sesion</a></li>
    </ul>
@endsection
