@extends('layouts.app')

@section('content')

{{-- Hero --}}
<div class="bg-gradient-to-br from-red-800 to-red-900 rounded-2xl p-10 mb-10 text-center text-white shadow-xl">
    <p class="text-amber-300 text-sm font-semibold uppercase tracking-widest mb-2">Bienvenido a</p>
    <h1 class="text-4xl font-bold mb-3">Fonda Doña Carmen</h1>
    <p class="text-red-200 text-lg mb-6">Las mejores garnachas de San Antonio Tecomitl</p>
    @guest
        <a href="{{ route('register') }}"
           class="bg-amber-400 hover:bg-amber-300 text-red-900 font-bold px-8 py-3 rounded-xl text-lg transition shadow">
            Reservar una mesa
        </a>
    @else
        <a href="{{ route('reservaciones.create') }}"
           class="bg-amber-400 hover:bg-amber-300 text-red-900 font-bold px-8 py-3 rounded-xl text-lg transition shadow">
            Hacer una reservación
        </a>
    @endguest
</div>

{{-- Menú --}}
<div class="mb-6">
    <h2 class="text-2xl font-bold text-stone-800 mb-1">Nuestro Menú</h2>
    <p class="text-stone-500 text-sm">Precios por persona · Ingredientes frescos del día</p>
</div>

@foreach($categories as $category)
    @if($category->products->count())
    <div class="mb-10">
        <div class="flex items-center gap-3 mb-4">
            <span class="bg-red-800 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                {{ $category->name }}
            </span>
            <div class="flex-1 h-px bg-stone-200"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($category->products as $product)
            <div class="bg-white rounded-xl shadow-sm border border-stone-100 p-5 hover:shadow-md transition group">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="font-semibold text-stone-800 group-hover:text-red-700 transition">
                            {{ $product->name }}
                        </h3>
                        @if($product->description)
                            <p class="text-stone-400 text-sm mt-1">{{ $product->description }}</p>
                        @endif
                    </div>
                    <span class="bg-amber-50 text-amber-700 font-bold text-lg px-3 py-1 rounded-lg ml-3 shrink-0">
                        ${{ number_format($product->price, 2) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
@endforeach

{{-- CTA inferior --}}
@guest
<div class="bg-amber-50 border border-amber-200 rounded-2xl p-8 text-center mt-8">
    <p class="text-stone-700 font-semibold text-lg mb-1">¿Te antojaste?</p>
    <p class="text-stone-500 text-sm mb-5">Crea una cuenta para reservar tu mesa y elegir tu pedido</p>
    <div class="flex gap-3 justify-center">
        <a href="{{ route('register') }}"
           class="bg-red-800 hover:bg-red-700 text-white font-semibold px-6 py-2.5 rounded-xl transition">
            Crear cuenta
        </a>
        <a href="{{ route('login') }}"
           class="border border-red-800 text-red-800 hover:bg-red-50 font-semibold px-6 py-2.5 rounded-xl transition">
            Iniciar sesión
        </a>
    </div>
</div>
@endguest

@endsection