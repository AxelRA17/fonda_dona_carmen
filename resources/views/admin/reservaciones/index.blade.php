@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-stone-800">Panel de administración</h1>
    <p class="text-stone-500 text-sm mt-1">Fonda Doña Carmen · San Antonio Tecomitl</p>
</div>

{{-- Navegación admin --}}
@include('admin.partials.nav')

{{-- Tarjetas de resumen --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-stone-100 p-5">
        <p class="text-xs text-stone-400 uppercase tracking-wide">Total</p>
        <p class="text-3xl font-bold text-stone-800 mt-1">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-amber-100 p-5">
        <p class="text-xs text-amber-500 uppercase tracking-wide">Pendientes</p>
        <p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['pendientes'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-green-100 p-5">
        <p class="text-xs text-green-500 uppercase tracking-wide">Confirmadas</p>
        <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['confirmadas'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-red-100 p-5">
        <p class="text-xs text-red-400 uppercase tracking-wide">Hoy</p>
        <p class="text-3xl font-bold text-red-700 mt-1">{{ $stats['hoy_total'] }}</p>
        <p class="text-xs text-stone-400 mt-1">
            {{ $stats['hoy_pendientes'] }} pend. · {{ $stats['hoy_confirmadas'] }} conf.
        </p>
    </div>
</div>

{{-- Filtros --}}
<form method="GET" action="{{ route('admin.reservaciones.index') }}"
      class="bg-white rounded-xl shadow-sm border border-stone-100 p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-xs font-medium text-stone-500 mb-1">Buscar cliente</label>
        <input type="text" name="q" value="{{ request('q') }}"
               placeholder="Nombre o correo…"
               class="border border-stone-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 w-48">
    </div>
    <div>
        <label class="block text-xs font-medium text-stone-500 mb-1">Estado</label>
        <select name="status"
                class="border border-stone-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            <option value="">Todos</option>
            <option value="pendiente"  {{ request('status') === 'pendiente'  ? 'selected' : '' }}>Pendiente</option>
            <option value="confirmada" {{ request('status') === 'confirmada' ? 'selected' : '' }}>Confirmada</option>
            <option value="cancelada"  {{ request('status') === 'cancelada'  ? 'selected' : '' }}>Cancelada</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-stone-500 mb-1">Fecha</label>
        <input type="date" name="fecha" value="{{ request('fecha') }}"
               class="border border-stone-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
    </div>
    <button type="submit"
            class="bg-red-800 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg text-sm transition">
        Filtrar
    </button>
    @if(request()->hasAny(['q','status','fecha']))
    <a href="{{ route('admin.reservaciones.index') }}"
       class="text-sm text-stone-400 hover:text-stone-600 py-2 transition">
        × Limpiar
    </a>
    @endif
</form>

{{-- Tabla --}}
<div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-stone-50 border-b border-stone-100">
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">#</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Cliente</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Fecha</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Hora</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Mesa</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Pers.</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Estado</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-50">
            @forelse($reservations as $r)
            <tr class="hover:bg-stone-50 transition {{ $r->date === $today ? 'bg-amber-50/40' : '' }}">
                <td class="px-5 py-4 text-stone-400 font-mono text-xs">{{ $r->id }}</td>
                <td class="px-5 py-4">
                    <p class="font-medium text-stone-800">{{ $r->user->name }}</p>
                    <p class="text-stone-400 text-xs">{{ $r->user->email }}</p>
                    @if($r->user->phone)
                        <p class="text-stone-400 text-xs">{{ $r->user->phone }}</p>
                    @endif
                </td>
                <td class="px-5 py-4 text-stone-600">
                    {{ \Carbon\Carbon::parse($r->date)->format('d/m/Y') }}
                    @if($r->date === $today)
                        <span class="ml-1 text-xs bg-amber-100 text-amber-700 font-semibold px-1.5 py-0.5 rounded">Hoy</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-stone-600">{{ $r->time }}</td>
                <td class="px-5 py-4 text-stone-600">Mesa {{ $r->table->number }}</td>
                <td class="px-5 py-4 text-stone-600">{{ $r->guests }}</td>
                <td class="px-5 py-4">
                    <form method="POST" action="{{ route('admin.reservaciones.status', $r->id) }}">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()"
                                class="text-xs border border-stone-200 rounded-lg px-2 py-1.5 focus:outline-none focus:ring-2 focus:ring-red-400 cursor-pointer
                                {{ $r->status === 'confirmada' ? 'bg-green-50 text-green-700' :
                                   ($r->status === 'cancelada'  ? 'bg-red-50 text-red-700' :
                                                                   'bg-amber-50 text-amber-700') }}">
                            <option value="pendiente"  {{ $r->status === 'pendiente'  ? 'selected' : '' }}>⏳ Pendiente</option>
                            <option value="confirmada" {{ $r->status === 'confirmada' ? 'selected' : '' }}>✓ Confirmada</option>
                            <option value="cancelada"  {{ $r->status === 'cancelada'  ? 'selected' : '' }}>✗ Cancelada</option>
                        </select>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-16 text-stone-400">
                    <p class="text-4xl mb-3">📋</p>
                    <p>No se encontraron reservaciones con ese filtro</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Paginación --}}
@if($reservations->hasPages())
<div class="mt-6">
    {{ $reservations->links() }}
</div>
@endif

@endsection
