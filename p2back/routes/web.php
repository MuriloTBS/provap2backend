<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;

Route::get('/', function () {
    return redirect()->route('categorias.index');
});

// Cria automaticamente as rotas: index, create, store, show, edit, update, destroy
Route::resource('categorias', CategoriaController::class);