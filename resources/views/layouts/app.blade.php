<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Fonda Doña Carmen') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 min-h-screen font-sans">

    <nav class="bg-red-800 shadow-lg sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="text-2xl">🌮</span>
                <div>
                    <p class="text-white font-bold text-lg leading-none">Doña Carmen</p>
                    <p class="text-red-200 text-xs">San Antonio Tecomitl</p>
                </div>
            </a>
            <div class="flex gap-1 sm:gap-2 items-center">
                <a href="{{ route('home') }}"
                   class="text-red-100 hover:text-white px-2 sm:px-3 py-1.5 rounded-lg hover:bg-red-700 text-sm transition hidden sm:inline-block">
                    Menú
                </a>
                @auth
                    @if(auth()->user()->hasRole('cliente'))
                        <a href="{{ route('reservaciones.index') }}"
                           class="text-red-100 hover:text-white px-2 sm:px-3 py-1.5 rounded-lg hover:bg-red-700 text-sm transition hidden sm:inline-block">
                            Mis reservaciones
                        </a>
                        <a href="{{ route('reservaciones.create') }}"
                           class="bg-amber-400 hover:bg-amber-300 text-red-900 font-semibold px-3 sm:px-4 py-1.5 rounded-lg text-sm transition">
                            + Reservar
                        </a>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.reservaciones.index') }}"
                           class="bg-amber-400 hover:bg-amber-300 text-red-900 font-semibold px-3 sm:px-4 py-1.5 rounded-lg text-sm transition">
                            Panel Admin
                        </a>
                    @endif
                    <span class="text-red-300 text-xs hidden sm:inline ml-1">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="text-red-200 hover:text-white text-sm px-2 py-1.5 transition">
                            Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="text-red-100 hover:text-white px-2 sm:px-3 py-1.5 rounded-lg hover:bg-red-700 text-sm transition">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}"
                       class="bg-amber-400 hover:bg-amber-300 text-red-900 font-semibold px-3 sm:px-4 py-1.5 rounded-lg text-sm transition">
                        Registrarse
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2">
                <span class="text-green-500 font-bold text-lg">✓</span>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl flex items-center gap-2">
                <span class="text-red-500 font-bold text-lg">✗</span>
                {{ session('error') }}
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="bg-red-900 text-red-200 text-center py-6 mt-12 text-sm">
        <p class="font-semibold text-white">Fonda Doña Carmen</p>
        <p class="mt-1">San Antonio Tecomitl, Ciudad de México</p>
        <p class="mt-1 text-red-400 text-xs">¡Bienvenido a la mejor fonda del pueblo!</p>
    </footer>

    @stack('scripts')

</body>
</html>