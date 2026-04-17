<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('number')->get();
        return view('admin.mesas.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.mesas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'number'   => ['required', 'integer', 'unique:tables'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        Table::create($request->only('number', 'capacity'));

        return redirect()->route('admin.mesas.index')
            ->with('success', 'Mesa creada correctamente.');
    }

    public function edit($id)
    {
        $table = Table::findOrFail($id);
        return view('admin.mesas.edit', compact('table'));
    }

    public function update(Request $request, $id)
    {
        $table = Table::findOrFail($id);

        $request->validate([
            'number'   => ['required', 'integer', 'unique:tables,number,' . $id],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        $table->update($request->only('number', 'capacity', 'is_active'));

        return redirect()->route('admin.mesas.index')
            ->with('success', 'Mesa actualizada.');
    }

    public function destroy($id)
    {
        Table::findOrFail($id)->delete();

        return redirect()->route('admin.mesas.index')
            ->with('success', 'Mesa eliminada.');
    }
}