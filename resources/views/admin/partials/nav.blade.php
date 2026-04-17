{{-- Navegación interna del panel de administración --}}
<div class="flex gap-2 mb-6 border-b border-stone-200 pb-4">
    <a href="{{ route('admin.reservaciones.index') }}"
       class="px-4 py-2 rounded-lg text-sm font-medium transition
           {{ request()->routeIs('admin.reservaciones.*')
               ? 'bg-red-800 text-white'
               : 'text-stone-600 hover:bg-stone-100' }}">
        📋 Reservaciones
    </a>
    <a href="{{ route('admin.mesas.index') }}"
       class="px-4 py-2 rounded-lg text-sm font-medium transition
           {{ request()->routeIs('admin.mesas.*')
               ? 'bg-red-800 text-white'
               : 'text-stone-600 hover:bg-stone-100' }}">
        🪑 Mesas
    </a>
    <a href="{{ route('admin.productos.index') }}"
       class="px-4 py-2 rounded-lg text-sm font-medium transition
           {{ request()->routeIs('admin.productos.*')
               ? 'bg-red-800 text-white'
               : 'text-stone-600 hover:bg-stone-100' }}">
        🌮 Productos
    </a>
</div>
