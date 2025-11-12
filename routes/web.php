<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;


Route::get('/', function () {
    return redirect()->route('usuarios.index');
});

Route::get('/inicio-becas', function () {
    return view('usuarios.inicio-becas');
})->name('usuarios.inicio-becas');



Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');


Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');


Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');


Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])->name('usuarios.show');
