@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-stone-800">Nueva reservación</h1>
        <p class="text-stone-500 text-sm mt-1">Elige fecha, hora y tu pedido</p>
    </div>

    <form method="POST" action="{{ route('reservaciones.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-6">
            <h2 class="font-semibold text-stone-700 mb-4 flex items-center gap-2">
                <span class="bg-red-100 text-red-700 rounded-lg px-2 py-1 text-xs">📅</span>
                Datos de la reservación
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-600 mb-1.5">Fecha</label>
                    <input type="date" name="date" value="{{ old('date') }}" min="{{ date('Y-m-d') }}"
                           class="w-full border border-stone-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-600 mb-1.5">Hora</label>
                    <select name="time" class="w-full border border-stone-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                        @foreach(['12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00','20:00'] as $h)
                            <option value="{{ $h }}" {{ old('time') == $h ? 'selected' : '' }}>{{ $h }} hrs</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-600 mb-1.5">Personas</label>
                    <input type="number" name="guests" value="{{ old('guests', 2) }}" min="1" max="20"
                           class="w-full border border-stone-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-stone-600 mb-1.5">Notas (opcional)</label>
                <textarea name="notes" rows="2"
                          placeholder="Ej: cumpleaños, alergias, ocasión especial..."
                          class="w-full border border-stone-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-6">
            <h2 class="font-semibold text-stone-700 mb-1 flex items-center gap-2">
                <span class="bg-amber-100 text-amber-700 rounded-lg px-2 py-1 text-xs">🌮</span>
                Pre-ordenar del menú
            </h2>
            <p class="text-stone-400 text-xs mb-5">Opcional · Puedes ordenar también al llegar</p>

            @foreach($products->groupBy('category.name') as $cat => $items)
                <p class="text-xs font-bold text-red-700 uppercase tracking-widest mb-3 mt-4">{{ $cat }}</p>
                <div class="space-y-2">
                    @foreach($items as $product)
                    <div id="row-{{ $product->id }}"
                         class="flex items-center justify-between bg-stone-50 rounded-xl px-4 py-3 transition border border-transparent">
                        <div>
                            <p class="text-sm font-medium text-stone-800">{{ $product->name }}</p>
                            <p class="text-xs text-amber-600 font-semibold">${{ number_format($product->price, 2) }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="change({{ $product->id }}, -1)"
                                    class="w-9 h-9 rounded-xl bg-stone-200 hover:bg-red-100 text-stone-700 font-bold text-lg transition flex items-center justify-center select-none">
                                −
                            </button>
                            <div class="flex flex-col items-center min-w-[40px]">
                                <span id="qty-display-{{ $product->id }}"
                                      class="text-xl font-bold text-stone-800 leading-none">0</span>
                                <input type="hidden" name="products[{{ $product->id }}]"
                                       id="qty-{{ $product->id }}" value="0">
                                <span class="text-xs text-stone-400 mt-1">cant.</span>
                            </div>
                            <button type="button" onclick="change({{ $product->id }}, 1)"
                                    class="w-9 h-9 rounded-xl bg-stone-200 hover:bg-green-100 text-stone-700 font-bold text-lg transition flex items-center justify-center select-none">
                                +
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <button type="submit"
                class="w-full bg-red-800 hover:bg-red-700 text-white font-bold py-4 rounded-2xl text-lg transition shadow-md">
            Confirmar reservación
        </button>
    </form>
</div>

@endsection

@push('scripts')
<script>
function change(id, delta) {
    const input   = document.getElementById('qty-' + id);
    const display = document.getElementById('qty-display-' + id);
    const row     = document.getElementById('row-' + id);
    const val     = Math.max(0, Math.min(20, parseInt(input.value) + delta));

    input.value          = val;
    display.textContent  = val;

    if (val > 0) {
        row.classList.add('bg-amber-50', 'border-amber-200');
        row.classList.remove('bg-stone-50', 'border-transparent');
        display.classList.add('text-amber-600');
        display.classList.remove('text-stone-800');
    } else {
        row.classList.remove('bg-amber-50', 'border-amber-200');
        row.classList.add('bg-stone-50', 'border-transparent');
        display.classList.remove('text-amber-600');
        display.classList.add('text-stone-800');
    }
}
</script>
@endpush