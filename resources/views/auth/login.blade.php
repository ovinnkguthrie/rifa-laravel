@extends('layouts.app')

@section('title', 'Iniciar sesion')

@section('content')
    <p>{{ $mensaje }}</p>

    <form method="POST" action="{{ url('/') }}">
        @csrf
        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" required>
        <br><br>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required>
        <br><br>

        <label for="respuesta_captcha">Resuelve la operacion:</label>
        {{ $num1 }} {{ $simbolo }} {{ $num2 }}

        <input type="number" id="respuesta_captcha" name="respuesta_captcha" required>
        <br><br>

        <input type="submit" value="Ingresar">
    </form>
@endsection
