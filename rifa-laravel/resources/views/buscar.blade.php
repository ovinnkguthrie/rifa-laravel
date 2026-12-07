@extends('layouts.app')

@section('title', 'Buscar participanta')

@section('content')
    <h1>Buscar participant</h1>

    <form method="GET" action="{{ url('/buscar') }}">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <br><br>

        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" name="apellido" required>
        <br><br>

        <label for="ciudad">Ciudad:</label>
        <input type="text" id="ciudad" name="ciudad" required>
        <br><br>

        <label for="categoria">Categoria:</label>
        <input type="text" id="categoria" name="categoria" required>
        <br><br>

        <button type="submit" name="buscar" value="1">Buscar</button>
    </form>

    <p>{{ $mensaje }}</p>

    <p><a href="{{ url('/panel') }}">Volver al panel</a></p>
@endsection
