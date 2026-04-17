@extends('layouts.app')
@section('content')

{{-- Cabecera --}}
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-stone-800">Productos del menú</h1>
        <p class="text-stone-500 text-sm mt-1">{{ $products->count() }} productos registrados</p>
    </div>
    <a href="{{ route('admin.productos.create') }}"
       class="bg-red-800 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">
        + Nuevo producto
    </a>
</div>

{{-- Navegación admin --}}
@include('admin.partials.nav')

{{-- Tabla --}}
@if($products->isEmpty())
<div class="bg-white rounded-2xl shadow-sm border border-stone-100 py-20 text-center">
    <p class="text-5xl mb-4">🌮</p>
    <p class="text-stone-600 font-semibold text-lg">No hay productos registrados</p>
    <p class="text-stone-400 text-sm mt-1 mb-6">Agrega los platillos de la fonda</p>
    <a href="{{ route('admin.productos.create') }}"
       class="bg-red-800 hover:bg-red-700 text-white font-semibold px-6 py-2.5 rounded-xl transition">
        Agregar primer producto
    </a>
</div>
@else
<div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-stone-50 border-b border-stone-100">
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Producto</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Categoría</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Precio</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Disponible</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wide">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-50">
            @foreach($products->groupBy('category.name') as $categoria => $items)
                <tr class="bg-red-50">
                    <td colspan="5" class="px-5 py-2 text-xs font-bold text-red-700 uppercase tracking-widest">
                        {{ $categoria }}
                    </td>
                </tr>
                @foreach($items as $product)
                <tr class="hover:bg-stone-50 transition">
                    <td class="px-5 py-4">
                        <p class="font-medium text-stone-800">{{ $product->name }}</p>
                        @if($product->description)
                            <p class="text-stone-400 text-xs mt-0.5">{{ Str::limit($product->description, 50) }}</p>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-stone-500 text-xs">{{ $product->category->name ?? '—' }}</td>
                    <td class="px-5 py-4 font-semibold text-amber-700">${{ number_format($product->price, 2) }}</td>
                    <td class="px-5 py-4">
                        <form method="POST" action="{{ route('admin.productos.update', $product->id) }}">
                            @csrf @method('PUT')
                            <input type="hidden" name="category_id"  value="{{ $product->category_id }}">
                            <input type="hidden" name="name"         value="{{ $product->name }}">
                            <input type="hidden" name="description"  value="{{ $product->description }}">
                            <input type="hidden" name="price"        value="{{ $product->price }}">
                            <input type="hidden" name="is_available" value="{{ $product->is_available ? '0' : '1' }}">
                            <button type="submit"
                                    class="px-3 py-1 rounded-full text-xs font-semibold transition
                                        {{ $product->is_available
                                            ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                            : 'bg-stone-100 text-stone-500 hover:bg-stone-200' }}">
                                {{ $product->is_available ? '✓ Sí' : '✗ No' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-5 py-4 flex gap-3 items-center">
                        <a href="{{ route('admin.productos.edit', $product->id) }}"
                           class="text-sm text-red-700 hover:underline font-medium">Editar</a>
                        <form method="POST" action="{{ route('admin.productos.destroy', $product->id) }}">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('¿Eliminar «{{ $product->name }}»?')"
                                    class="text-sm text-stone-400 hover:text-red-600 transition">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>
@endif

@endsection
