@extends('layouts.app')

@section('content')
<h1>Nuevo gasto</h1>

@if ($errors->any())
  <ul>
    @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form action="{{ route('gastos.store') }}" method="POST">
  @csrf
  <p>
    <label>Descripción</label><br>
    <input name="descripcion" value="{{ old('descripcion') }}" required>
  </p>

  <p>
    <label>Monto</label><br>
    <input name="monto" type="number" step="0.01" value="{{ old('monto') }}" required>
  </p>

  <p>
    <label>Fecha</label><br>
    <input name="fecha" type="date" value="{{ old('fecha') }}" required>
  </p>

  <button type="submit">Guardar</button>
</form>

<p><a href="{{ route('gastos.index') }}">Volver</a></p>
@endsection