<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use Illuminate\Http\Request;

class GastoController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = \App\Models\Gasto::query();

        if ($request->filled('from')) {
            $query->where('fecha', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->where('fecha', '<=', $request->input('to'));
        }

        $gastos = $query->orderByDesc('fecha')->get();

        $total = $gastos->sum('monto');

        return view('gastos.index', [
            'gastos' => $gastos,
            'total' => $total,
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ]);
    }

    public function create()
    {
        return view('gastos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'descripcion' => ['required', 'string', 'max:255'],
            'monto' => ['required', 'numeric', 'min:0'],
            'fecha' => ['required', 'date'],
        ]);

        Gasto::create($data);

        return redirect()->route('gastos.index')->with('ok', 'Gasto creado.');
    }

    public function edit(Gasto $gasto)
    {
        return view('gastos.edit', compact('gasto'));
    }

    public function update(Request $request, Gasto $gasto)
    {
        $data = $request->validate([
            'descripcion' => ['required', 'string', 'max:255'],
            'monto' => ['required', 'numeric', 'min:0'],
            'fecha' => ['required', 'date'],
        ]);

        $gasto->update($data);

        return redirect()->route('gastos.index')->with('ok', 'Gasto actualizado.');
    }

    public function destroy(Gasto $gasto)
    {
        $gasto->delete();
        return redirect()->route('gastos.index')->with('ok', 'Gasto eliminado.');
    }
}