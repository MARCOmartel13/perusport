<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeruSport - Torneos Deportivos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">
    <nav class="bg-red-700 text-white shadow-md mb-8">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('web.torneos.index') }}" class="text-2xl font-black tracking-wider uppercase">
                Peru<span class="text-yellow-400">Sport</span>
            </a>
            
            <div class="flex items-center space-x-4 text-sm font-semibold">
                <a href="{{ route('web.torneos.index') }}" class="hover:text-yellow-300">Torneos</a>

                @auth
                    <a href="{{ route('web.torneos.create') }}" class="bg-yellow-400 text-red-900 px-3 py-1.5 rounded font-bold hover:bg-yellow-300 transition">
                        + Crear Torneo
                    </a>
                    <span class="text-gray-200">| {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs bg-red-900 hover:bg-red-950 px-2.5 py-1.5 rounded text-white font-bold">
                            Cerrar Sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-yellow-300">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="bg-white text-red-700 px-3 py-1.5 rounded font-bold hover:bg-gray-100 transition">
                        Registrarse
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 pb-12">
        @yield('content')
    </main>

    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let scrollpos = localStorage.getItem('scrollpos');
            if (scrollpos && !window.location.hash) {
                window.scrollTo(0, scrollpos);
                localStorage.removeItem('scrollpos');
            }
        });

        window.addEventListener("beforeunload", function() {
            localStorage.setItem('scrollpos', window.scrollY);
        });
    </script>
</body>
</html>