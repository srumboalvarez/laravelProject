<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProjecteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('clients/index', [ClientController::class, 'index'])->name('clients.index');
Route::get('clients/create', [ClientController::class, 'create'])->name('clients.create');
Route::post('clients', [ClientController::class, 'store'])->name('clients.store');
Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');

Route::get('projectes/index', [ProjecteController::class, 'index'])->name('projectes.index');
Route::get('projectes/{projecte}', [ProjecteController::class, 'show'])->name('projectes.show');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
