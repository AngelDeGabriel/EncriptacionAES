@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl w-full">
        @if(isset($usuario))
          
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-100 text-emerald-600">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h1 class="mt-4 text-3xl font-extrabold text-slate-900 tracking-tight">
                    Registro completado
                </h1>
                <p class="mt-2 text-lg text-slate-600">
                    Hola <span class="font-semibold">{{ $usuario->nombre }} {{ $usuario->apellidos }}</span>, tu información ha sido guardada con éxito.
                </p>
            </div>

          
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 divide-y divide-slate-200">
               
                <div class="px-6 py-5">
                    <h2 class="text-sm font-medium text-slate-500">Folio de beca asignado</h2>
                    <p class="mt-2 text-3xl font-bold text-sky-700 font-mono tracking-widest">
                        {{ $usuario->folio_beca ?? '—' }}
                    </p>
                </div>

              
                <div class="px-6 py-5 grid gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Matrícula</dt>
                        <dd class="mt-1 text-sm text-slate-900 font-mono">{{ $usuario->matricula ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">CURP</dt>
                        <dd class="mt-1 text-sm text-slate-900 font-mono">{{ $usuario->curp ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Dirección</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $usuario->direccion ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">NSS</dt>
                        <dd class="mt-1 text-sm text-slate-900 font-mono">{{ $usuario->nss ?? '—' }}</dd>
                    </div>
                </div>
            </div>

            
            <div class="mt-8 text-center">
                <a href="{{ route('usuarios.inicio-becas') }}"
                   class="inline-flex items-center px-6 py-3 rounded-xl font-semibold text-white bg-sky-700
                          hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2
                          transition shadow hover:shadow-lg">
                    Volver al inicio
                </a>
            </div>
        @else
            
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-rose-100 text-rose-600">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h1 class="mt-4 text-3xl font-extrabold text-slate-900 tracking-tight">
                    Usuario no encontrado
                </h1>
                <p class="mt-2 text-lg text-slate-600">
                    No se pudo cargar la información del registro.
                </p>
                <div class="mt-8">
                    <a href="{{ route('usuarios.inicio-becas') }}"
                       class="inline-flex items-center px-6 py-3 rounded-xl font-semibold text-white bg-slate-700
                              hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2
                              transition shadow hover:shadow-lg">
                        Volver al inicio
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection