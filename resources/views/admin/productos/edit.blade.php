@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold text-stone-800 mb-6">Editar producto</h1>
    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-6">
        <form method="POST" action="{{ route('admin.productos.update', $product->id) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">Categoría</label>
                <select name="category_id" required
                        class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">Nombre</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">Descripción (opcional)</label>
                <textarea name="description" rows="2"
                          class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none">{{ old('description', $product->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">Precio</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_available" id="is_available" value="1"
                       {{ old('is_available', $product->is_available) ? 'checked' : '' }}
                       class="rounded border-stone-300 text-red-700 focus:ring-red-400">
                <label for="is_available" class="text-sm text-stone-600">Disponible en el menú</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-red-800 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition">
                    Actualizar producto
                </button>
                <a href="{{ route('admin.productos.index') }}"
                   class="flex-1 text-center border border-stone-200 text-stone-600 font-medium py-3 rounded-xl hover:bg-stone-50 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection