<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtistaController;
use App\Http\Controllers\MusicaController;

// Rota padrão (tela inicial do Laravel ou sua página inicial)
Route::get('/', function () {
    return view('welcome');
});

// Rotas de Artista
Route::get('/artista/cadastrar', [ArtistaController::class, 'show'])->name('artista.show');
Route::post('/artista/salvar', [ArtistaController::class, 'store'])->name('artista.store');

// Rotas de Música
Route::get('/musica/cadastrar', [MusicaController::class, 'show'])->name('musica.show');
Route::post('/musica/salvar', [MusicaController::class, 'store'])->name('musica.store');

