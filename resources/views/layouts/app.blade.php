<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeruSport - Torneos Deportivos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased min-h-screen flex flex-col">

    <nav style="background-color: #B91C1C;" class="text-white px-6 py-4 flex justify-between items-center shadow">
        <a href="{{ route('web.torneos.index') }}" class="font-extrabold text-xl tracking-wide">
            PERU<span style="color: #FACC15;">SPORT</span>
        </a>

        <div class="flex items-center gap-6 text-sm font-semibold">
            <a href="{{ route('web.torneos.index') }}"
               class="hover:underline {{ request()->routeIs('web.torneos.index') ? 'text-yellow-300 underline' : '' }}">
                Catálogo de Torneos
            </a>

            @auth
                @if((auth()->user()->rol ?? 'cliente') === 'cliente')
                    <a href="{{ route('web.cliente.inscripciones') }}"
                       class="hover:underline {{ request()->routeIs('web.cliente.inscripciones') ? 'text-yellow-300 underline' : '' }}">
                        Mis Inscripciones
                    </a>
                @else
                    <a href="{{ route('web.torneos.create') }}"
                       style="background-color: #FACC15; color: #1F2937;"
                       class="px-3 py-1.5 rounded font-bold hover:opacity-90">
                        + Crear Torneo
                    </a>
                @endif

                <span class="opacity-90">| {{ strtoupper(auth()->user()->name) }}</span>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-900 hover:bg-red-950 px-3 py-1.5 rounded text-xs">
                        Cerrar Sesión
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:underline">
                    Iniciar Sesión
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       style="background-color: #FACC15; color: #1F2937;"
                       class="px-3 py-1.5 rounded font-bold hover:opacity-90">
                        Crear Cuenta
                    </a>
                @endif
            @endauth
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

</body>
</html>