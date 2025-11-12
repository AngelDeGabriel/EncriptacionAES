@extends('layouts.app')

@section('content')
<section class="min-h-screen bg-slate-50">
   
    <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-20 pb-16 text-center">
        <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">
            Sistema de Becas
        </h1>
        <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">
            Gestiona y consulta todas las oportunidades de becas disponibles para los estudiantes de tu institución.
        </p>
        <div class="mt-8">
            <a href="{{ route('usuarios.create') }}"
               class="inline-flex items-center px-6 py-3 rounded-xl font-semibold text-white bg-sky-700
                      hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2
                      transition shadow hover:shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Registrarme a una beca
            </a>
        </div>
    </div>

  
    <div class="max-w-5xl mx-auto px-6 lg:px-8 pb-20">
        <h2 class="text-2xl font-bold text-slate-900 text-center mb-10">Becas disponibles</h2>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
          
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow hover:shadow-lg transition">
                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Beca MongoBB</h3>
                <p class="text-sm text-slate-600 mt-1">Promedio mínimo 9.0</p>
            </div>

            
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow hover:shadow-lg transition">
                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-sky-100 text-sky-600 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2h10a2 2 0 002-2v-1a2 2 0 012-2h1.945M7.737 11l-.544 1.362A1 1 0 008.156 14h7.688a1 1 0 00.963-1.638L16.263 11M9 19v-4m6 4v-4m-6 2h6"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Beca Lania</h3>
                <p class="text-sm text-slate-600 mt-1">Intercambio Xalapa</p>
            </div>

           
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow hover:shadow-lg transition">
                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Beca Treviño</h3>
                <p class="text-sm text-slate-600 mt-1">Sede Xalapa</p>
            </div>

           
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow hover:shadow-lg transition">
                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-amber-100 text-amber-600 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-slate-900">Beca Remolino</h3>
                <p class="text-sm text-slate-600 mt-1">Solo Papantla</p>
            </div>
        </div>
    </div>
</section>
@endsection