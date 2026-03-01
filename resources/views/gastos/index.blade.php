@extends('layouts.app')

@section('content')
<h1>Gastos</h1>

<form method="GET" action="{{ route('gastos.index') }}" style="margin-bottom: 12px;">
  <label>Desde:</label>
  <input type="date" name="from" value="{{ request('from') }}">

  <label>Hasta:</label>
  <input type="date" name="to" value="{{ request('to') }}">

  <button type="submit">Filtrar</button>
  <a href="{{ route('gastos.index') }}">Limpiar</a>
</form>

<p><strong>Total:</strong> ${{ number_format($total, 2, ',', '.') }}</p>

<p><a href="{{ route('gastos.create') }}">+ Nuevo gasto</a></p>

<table border="1" cellpadding="6">
  <thead>
    <tr>
      <th>Fecha</th>
      <th>Descripción</th>
      <th>Monto</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
  @forelse($gastos as $gasto)
    <tr>
      <td>{{ $gasto->fecha }}</td>
      <td>{{ $gasto->descripcion }}</td>
      <td>${{ number_format($gasto->monto, 2, ',', '.') }}</td>
      <td>
        <a href="{{ route('gastos.edit', $gasto) }}">Editar</a>
        <form action="{{ route('gastos.destroy', $gasto) }}" method="POST" style="display:inline">
          @csrf
          @method('DELETE')
          <button type="submit" onclick="return confirm('¿Eliminar gasto?')">Eliminar</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="4">Sin gastos aún.</td></tr>
  @endforelse
  </tbody>
</table>
@endsection