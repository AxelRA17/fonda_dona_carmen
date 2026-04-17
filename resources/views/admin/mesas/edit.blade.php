@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold text-stone-800 mb-6">Editar Mesa {{ $table->number }}</h1>
    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-6">
        <form method="POST" action="{{ route('admin.mesas.update', $table->id) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">Número de mesa</label>
                <input type="number" name="number" value="{{ old('number', $table->number) }}" required
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                @error('number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">Capacidad (personas)</label>
                <input type="number" name="capacity" value="{{ old('capacity', $table->capacity) }}" min="1" required
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                @error('capacity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $table->is_active) ? 'checked' : '' }}
                       class="rounded border-stone-300 text-red-700 focus:ring-red-400">
                <label for="is_active" class="text-sm text-stone-600">Mesa activa (disponible para reservaciones)</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-red-800 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition">
                    Guardar cambios
                </button>
                <a href="{{ route('admin.mesas.index') }}"
                   class="flex-1 text-center border border-stone-200 text-stone-600 font-medium py-3 rounded-xl hover:bg-stone-50 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
