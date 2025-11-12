<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encriptación Treviño</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">

<!-- ========= NAVBAR PROFESIONAL ========= -->
<header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-200">
    <nav class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Logo / Nombre -->
            <a href="#" class="flex items-center space-x-2">
                <span class="text-slate-900 font-bold text-xl tracking-tight">
                    Encriptación Treviño
                </span>
            </a>

            <!-- Links desktop -->
            <div class="hidden md:flex items-center space-x-2">
                <a href="{{ route('usuarios.index') }}"
                   class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 rounded-md hover:bg-slate-100 transition">
                    Ver Usuarios
                </a>
                <!-- CTA -->
                <a href="{{ route('usuarios.create') }}"
                   class="ml-4 px-4 py-2 text-sm font-semibold text-white bg-sky-700 rounded-md
                          hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2
                          transition">
                    Registrar
                </a>
            </div>

            <!-- Botón móvil -->
            <button id="menuBtn" class="md:hidden p-2 rounded-md text-slate-600 hover:bg-slate-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 6h18M3 12h18M3 18h18"/>
                </svg>
            </button>
        </div>

        <!-- Menú móvil desplegable -->
        <div id="mobileMenu" class="hidden md:hidden pb-4 pt-2 border-t border-slate-200">
            <a href="{{ route('usuarios.index') }}"
               class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 rounded-md">
                Ver Usuarios
            </a>
            <a href="{{ route('usuarios.create') }}"
               class="mt-2 block px-4 py-2 text-sm font-semibold text-white bg-sky-700
                      hover:bg-sky-800 rounded-md text-center">
                Registrar
            </a>
        </div>
    </nav>
</header>
<!-- ========= FIN NAVBAR ========= -->

<!-- CONTENIDO DINÁMICO -->
<main class="max-w-7xl mx-auto px-6 lg:px-8 py-10">
    @yield('content')
</main>

<script>
    const btn  = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');
    btn.addEventListener('click', () => menu.classList.toggle('hidden'));
</script>

</body>
</html>