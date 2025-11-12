@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl w-full bg-white rounded-2xl shadow-lg border border-slate-200">
      
        <div class="px-8 pt-8 pb-6 border-b border-slate-200">
            <h1 class="text-2xl font-semibold text-slate-900 text-center">
                Beca Construyendo Treviño
            </h1>
            <p class="mt-2 text-sm text-slate-600 text-center">
                Completa los siguientes campos para registrarte a la beca Treviño
            </p>
        </div>

        <!-- Formulario -->
        <form action="{{ route('usuarios.store') }}" method="POST" class="px-8 pb-8 space-y-6">
            @csrf

            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-slate-700 mb-1">Nombre</label>
                <input id="nombre" name="nombre" type="text" required
                       class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2
                              placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500
                              focus:border-sky-500 transition">
            </div>

            <!-- Apellidos -->
            <div>
                <label for="apellidos" class="block text-sm font-medium text-slate-700 mb-1">Apellidos</label>
                <input id="apellidos" name="apellidos" type="text" required
                       class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2
                              placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500
                              focus:border-sky-500 transition">
            </div>

            <!-- CURP -->
            <div>
                <label for="curp" class="block text-sm font-medium text-slate-700 mb-1">CURP</label>
                <input id="curp" name="curp" type="text" required maxlength="18"
                       class="w-full uppercase rounded-lg border border-slate-300 bg-slate-50 px-4 py-2
                              placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500
                              focus:border-sky-500 transition">
            </div>

            <!-- Dirección -->
            <div>
                <label for="direccion" class="block text-sm font-medium text-slate-700 mb-1">Dirección</label>
                <input id="direccion" name="direccion" type="text" required
                       class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2
                              placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500
                              focus:border-sky-500 transition">
            </div>

            <!-- Matrícula -->
            <div>
                <label for="matricula" class="block text-sm font-medium text-slate-700 mb-1">Matrícula</label>
                <input id="matricula" name="matricula" type="text" required
                       class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2
                              placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500
                              focus:border-sky-500 transition">
            </div>

            <!-- NSS -->
            <div>
                <label for="nss" class="block text-sm font-medium text-slate-700 mb-1">NSS</label>
                <input id="nss" name="nss" type="text" required maxlength="11"
                       class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2
                              placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500
                              focus:border-sky-500 transition">
            </div>

            <!-- Botón -->
            <button type="submit"
                    class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg
                           shadow-sm text-sm font-semibold text-white bg-sky-700
                           hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-offset-2
                           focus:ring-sky-500 transition">
                Registrar usuario
            </button>
        </form>
    </div>
</div>
@endsection