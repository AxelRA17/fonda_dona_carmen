@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-stone-800">Mis reservaciones</h1>
        <p class="text-stone-500 text-sm mt-1">Hola, {{ auth()->user()->name }}</p>
    </div>
    <a href="{{ route('reservaciones.create') }}"
       class="bg-red-800 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">
        + Nueva reservación
    </a>
</div>

@forelse($reservations as $r)
<div class="bg-white rounded-xl shadow-sm border border-stone-100 p-5 mb-4 flex justify-between items-center hover:shadow-md transition">
    <div class="flex items-center gap-4">
        <div class="bg-red-50 text-red-800 rounded-xl p-3 text-center min-w-[56px]">
            <p class="text-xl font-bold leading-none">{{ \Carbon\Carbon::parse($r->date)->format('d') }}</p>
            <p class="text-xs uppercase">{{ \Carbon\Carbon::parse($r->date)->format('M') }}</p>
        </div>
        <div>
            <p class="font-semibold text-stone-800">Mesa {{ $r->table->number }} · {{ $r->guests }} personas</p>
            <p class="text-stone-400 text-sm">{{ $r->time }} hrs</p>
            @if($r->notes)
                <p class="text-stone-400 text-xs mt-0.5">{{ Str::limit($r->notes, 40) }}</p>
            @endif
        </div>
    </div>
    <div class="flex items-center gap-3">
        <span class="px-3 py-1 rounded-full text-xs font-semibold
            {{ $r->status === 'confirmada' ? 'bg-green-100 text-green-700' :
               ($r->status === 'cancelada'  ? 'bg-red-100 text-red-600' :
                                              'bg-amber-100 text-amber-700') }}">
            {{ ucfirst($r->status) }}
        </span>
        <a href="{{ route('reservaciones.show', $r->id) }}"
           class="text-sm text-red-700 hover:underline font-medium">
            Ver detalle
        </a>
        @if($r->status === 'pendiente')
        <form method="POST" action="{{ route('reservaciones.cancel', $r->id) }}">
            @csrf @method('PATCH')
            <button onclick="return confirm('¿Cancelar esta reservación?')"
                    class="text-xs text-stone-400 hover:text-red-600 transition">
                Cancelar
            </button>
        </form>
        @endif
    </div>
</div>
@empty
<div class="bg-white rounded-2xl shadow-sm border border-stone-100 py-20 text-center">
    <p class="text-5xl mb-4">🍽️</p>
    <p class="text-stone-600 font-semibold text-lg">Aún no tienes reservaciones</p>
    <p class="text-stone-400 text-sm mt-1 mb-6">¡Anímate a reservar tu mesa!</p>
    <a href="{{ route('reservaciones.create') }}"
       class="bg-red-800 hover:bg-red-700 text-white font-semibold px-6 py-2.5 rounded-xl transition">
        Hacer mi primera reservación
    </a>
</div>
@endforelse

@endsection