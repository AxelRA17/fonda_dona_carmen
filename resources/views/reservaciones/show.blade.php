@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">

        {{-- Header --}}
        <div class="bg-red-800 px-6 py-5 text-white">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-red-200 text-xs uppercase tracking-widest">Reservación</p>
                    <p class="text-2xl font-bold">#{{ $reservation->id }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $reservation->status === 'confirmada' ? 'bg-green-400 text-green-900' :
                       ($reservation->status === 'cancelada'  ? 'bg-red-300 text-red-900' :
                                                                'bg-amber-300 text-amber-900') }}">
                    {{ ucfirst($reservation->status) }}
                </span>
            </div>
        </div>

        {{-- Detalles --}}
        <div class="p-6 space-y-3">
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-stone-50 rounded-xl p-3">
                    <p class="text-xs text-stone-400">Fecha</p>
                    <p class="font-semibold text-stone-800">{{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }}</p>
                </div>
                <div class="bg-stone-50 rounded-xl p-3">
                    <p class="text-xs text-stone-400">Hora</p>
                    <p class="font-semibold text-stone-800">{{ $reservation->time }} hrs</p>
                </div>
                <div class="bg-stone-50 rounded-xl p-3">
                    <p class="text-xs text-stone-400">Mesa</p>
                    <p class="font-semibold text-stone-800">Mesa {{ $reservation->table->number }}</p>
                </div>
                <div class="bg-stone-50 rounded-xl p-3">
                    <p class="text-xs text-stone-400">Personas</p>
                    <p class="font-semibold text-stone-800">{{ $reservation->guests }}</p>
                </div>
            </div>

            @if($reservation->notes)
            <div class="bg-amber-50 rounded-xl p-3">
                <p class="text-xs text-stone-400">Notas</p>
                <p class="text-stone-700 text-sm">{{ $reservation->notes }}</p>
            </div>
            @endif
        </div>

        {{-- Pedido --}}
        @if($reservation->items->count())
        <div class="px-6 pb-6">
            <p class="font-semibold text-stone-700 mb-3">Pedido</p>
            <div class="space-y-2">
                @foreach($reservation->items as $item)
                <div class="flex justify-between text-sm py-2 border-b border-stone-100">
                    <span class="text-stone-700">{{ $item->product->name }}
                        <span class="text-stone-400">× {{ $item->quantity }}</span>
                    </span>
                    <span class="font-medium text-stone-800">${{ number_format($item->quantity * $item->unit_price, 2) }}</span>
                </div>
                @endforeach
                <div class="flex justify-between font-bold pt-2">
                    <span class="text-stone-800">Total estimado</span>
                    <span class="text-red-700 text-lg">${{ number_format($reservation->total(), 2) }}</span>
                </div>
            </div>
        </div>
        @endif

        {{-- Acciones --}}
        <div class="px-6 pb-6 flex justify-between items-center">
            <a href="{{ route('reservaciones.index') }}"
               class="text-sm text-stone-400 hover:text-stone-600 transition">
                ← Volver
            </a>
            @if($reservation->status === 'pendiente')
            <form method="POST" action="{{ route('reservaciones.cancel', $reservation->id) }}">
                @csrf @method('PATCH')
                <button onclick="return confirm('¿Cancelar esta reservación?')"
                        class="bg-red-50 hover:bg-red-100 text-red-700 text-sm font-semibold px-4 py-2 rounded-xl transition">
                    Cancelar reservación
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection