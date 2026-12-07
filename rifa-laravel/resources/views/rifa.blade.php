@extends('layouts.app')

@section('title', 'Reserva de Numeros')

@section('content')
    <h1>Reserva de numueros de rifa</h1>

    <p>Cantidad de numeros: {{ $cantidad }}</p>
    <p>Precio por numero: {{ $precio }}</p>
    <p>Total: {{ $total }}</p>

    <form method="POST" action="{{ url('/rifa') }}">
        @csrf
        <button type="submit" name="accion" value="agregar">
            Agregar numero
        </button>

        <button type="submit" name="accion" value="quitar">
            Quitar numero
        </button>
    </form>

    <p><a href="{{ url('/panel') }}">Volver al panel</a></p>
@endsection
