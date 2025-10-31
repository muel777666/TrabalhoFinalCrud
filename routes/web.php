<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\CategoriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/produtos-page', function () {
    return view('produtos-page');
})->middleware(['auth', 'verified'])->name('produtos.page');

Route::get('/categorias-page', function () {
    return view('categorias-page');
})->middleware(['auth', 'verified'])->name('categorias.page');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rotas do CRUD de Produtos
    Route::resource('produtos', ProdutoController::class);
    
    // Rotas do CRUD de Categorias
    Route::resource('categorias', CategoriaController::class);
});

require __DIR__.'/auth.php';
