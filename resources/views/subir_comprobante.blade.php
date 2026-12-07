@extends('layouts.app')

@section('title', 'Subir comprobante')

@section('content')
    <h1>Subir comprobante</h1>

    <form method="POST" action="{{ url('/subir_comprobante') }}" enctype="multipart/form-data">
        @csrf
        <label for="comprobante">Selecciona el comprobante:</label>
        <input type="file" id="comprobante" name="comprobante" required>
        <br><br>

        <button type="submit">Subir archivo</button>
    </form>

    @if ($mensaje !== '')
        <p>{{ $mensaje }}</p>
    @endif

    <p><a href="{{ url('/panel') }}">Volver al panel</a></p>
@endsection
