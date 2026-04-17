<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Fonda Doña Carmen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <span class="text-5xl">🌮</span>
        <h1 class="text-2xl font-bold text-stone-800 mt-2">Fonda Doña Carmen</h1>
        <p class="text-stone-500 text-sm">San Antonio Tecomitl</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-8">
        <h2 class="text-xl font-bold text-stone-800 mb-6">Iniciar sesión</h2>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">
                    Correo electrónico
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition
                              @error('email') border-red-400 bg-red-50 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label class="text-sm font-medium text-stone-600">Contraseña</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-xs text-red-700 hover:underline">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>
                <input type="password" name="password" required
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition
                              @error('password') border-red-400 bg-red-50 @enderror">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Recuérdame --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember"
                       class="rounded border-stone-300 text-red-700 focus:ring-red-400">
                <label for="remember" class="text-sm text-stone-600">Recordar sesión</label>
            </div>

            <button type="submit"
                    class="w-full bg-red-800 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition shadow-sm mt-2">
                Entrar
            </button>
        </form>
    </div>

    <p class="text-center text-sm text-stone-500 mt-6">
        ¿No tienes cuenta?
        <a href="{{ route('register') }}" class="text-red-700 font-semibold hover:underline">
            Regístrate aquí
        </a>
    </p>

</div>
</body>
</html>