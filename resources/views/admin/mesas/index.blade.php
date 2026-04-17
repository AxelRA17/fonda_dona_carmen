@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-stone-800">Mesas</h1>
        <p class="text-stone-500 text-sm mt-1">{{ $tables->count() }} mesas registradas</p>
    </div>
    <a href="{{ route('admin.mesas.create') }}"
       class="bg-red-800 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">
        + Nueva mesa
    </a>
</div>

@include('admin.partials.nav')

<div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-stone-50 border-b border-stone-100">
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase">Número</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase">Capacidad</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase">Estado</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-50">
            @forelse($tables as $table)
            <tr class="hover:bg-stone-50 transition">
                <td class="px-5 py-4 font-semibold text-stone-800">Mesa {{ $table->number }}</td>
                <td class="px-5 py-4 text-stone-600">{{ $table->capacity }} personas</td>
                <td class="px-5 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        {{ $table->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                        {{ $table->is_active ? '✓ Activa' : '✗ Inactiva' }}
                    </span>
                </td>
                <td class="px-5 py-4 flex gap-3">
                    <a href="{{ route('admin.mesas.edit', $table->id) }}"
                       class="text-sm text-red-700 hover:underline font-medium">Editar</a>
                    <form method="POST" action="{{ route('admin.mesas.destroy', $table->id) }}">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('¿Eliminar Mesa {{ $table->number }}?')"
                                class="text-sm text-stone-400 hover:text-red-600 transition">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-16 text-stone-400">
                    <p class="text-4xl mb-3">🪑</p>
                    <p>No hay mesas registradas</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection