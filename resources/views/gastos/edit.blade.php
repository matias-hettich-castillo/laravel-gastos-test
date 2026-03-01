@extends('layouts.app')

@section('content')
<h1>Editar gasto</h1>

@if ($errors->any())
  <ul>
    @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form action="{{ route('gastos.update', $gasto) }}" method="POST">
  @csrf
  @method('PUT')

  <p>
    <label>Descripción</label><br>
    <input name="descripcion" value="{{ old('descripcion', $gasto->descripcion) }}" required>
  </p>

  <p>
    <label>Monto</label><br>
    <input name="monto" type="number" step="0.01" value="{{ old('monto', $gasto->monto) }}" required>
  </p>

  <p>
    <label>Fecha</label><br>
    <input name="fecha" type="date" value="{{ old('fecha', $gasto->fecha) }}" required>
  </p>

  <button type="submit">Actualizar</button>
</form>

<p><a href="{{ route('gastos.index') }}">Volver</a></p>
@endsection