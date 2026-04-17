<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta · Fonda Doña Carmen</title>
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
        <h2 class="text-xl font-bold text-stone-800 mb-6">Crear cuenta</h2>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            {{-- Nombre --}}
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">
                    Nombre completo
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition
                              @error('name') border-red-400 bg-red-50 @enderror">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">
                    Correo electrónico
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition
                              @error('email') border-red-400 bg-red-50 @enderror">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Teléfono --}}
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">
                    Teléfono
                    <span class="text-stone-400 font-normal">(opcional)</span>
                </label>
                <input type="tel" name="phone" value="{{ old('phone') }}"
                       placeholder="55 1234 5678"
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition">
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">
                    Contraseña
                </label>
                <input type="password" name="password" required
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition
                              @error('password') border-red-400 bg-red-50 @enderror">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmar password --}}
            <div>
                <label class="block text-sm font-medium text-stone-600 mb-1.5">
                    Confirmar contraseña
                </label>
                <input type="password" name="password_confirmation" required
                       class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition">
            </div>

            <button type="submit"
                    class="w-full bg-red-800 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition shadow-sm mt-2">
                Crear cuenta
            </button>
        </form>
    </div>

    <p class="text-center text-sm text-stone-500 mt-6">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="text-red-700 font-semibold hover:underline">
            Inicia sesión
        </a>
    </p>

</div>
</body>
</html>