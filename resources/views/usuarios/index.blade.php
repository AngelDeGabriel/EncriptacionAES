@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">


        <div class="sm:flex sm:items-center sm:justify-between mb-8">
            <h1 class="text-3xl font-semibold text-slate-900">Usuarios registrados</h1>
            <a href="{{ route('usuarios.create') }}"
               class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-sky-700 text-white text-sm font-medium
                      rounded-lg shadow hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500
                      focus:ring-offset-2 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Nuevo usuario
            </a>
        </div>

    
        @if (session('success'))
            <div class="mb-6 p-4 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200">
                {{ session('success') }}
            </div>
        @endif

      
        <div class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">ID</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Nombre</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Apellidos</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">CURP</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Dirección</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Matrícula</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">NSS</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Folio Beca</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @forelse ($usuarios as $u)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $u->id }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $u->nombre }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $u->apellidos }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700 font-mono">{{ $u->curp }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $u->direccion }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700 font-mono">{{ $u->matricula }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700 font-mono">{{ $u->nss }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700 font-mono">{{ $u->folio_beca }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="px-6 py-10 text-center text-sm text-slate-500">
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection