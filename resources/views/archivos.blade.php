@extends('layouts.app')

@section('title', 'Ver comprobantes')

@section('content')
    <h1>Comprobantes subidos</h1>

    @php
        $listado = array_values(array_filter((array) $archivos, fn ($a) => $a !== '.' && $a !== '..'));
    @endphp

    @if (count($listado) > 0)
        <ul>
            @foreach ($listado as $archivo)
                <li>{{ $archivo }}</li>
            @endforeach
        </ul>
    @else
        <p>No hay comprobantes subidos.</p>
    @endif

    <p><a href="{{ url('/panel') }}">Volver al panel</a></p>
@endsection
