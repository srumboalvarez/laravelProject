<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ComentariController;
use App\Http\Controllers\ProjecteController;
use App\Http\Controllers\RegistreTempsController;
use App\Http\Controllers\TicketController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    // ZONA GESTIO
    Route::middleware('rol:ADMIN,GESTOR')->group(function () {

        // CLIENTS (rutas estàtiques primer, dinàmiques al final)
        Route::get('clients/index', [ClientController::class, 'index'])->name('clients.index');
        Route::get('clients/create', [ClientController::class, 'create'])->name('clients.create');
        Route::post('clients', [ClientController::class, 'store'])->name('clients.store');
        Route::get('clients/edit/{client}', [ClientController::class, 'edit'])->name('clients.edit');
        Route::put('clients/update/{client}', [ClientController::class, 'update'])->name('clients.update');
        Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');

        // PROJECTES
        Route::get('projectes/create', [ProjecteController::class, 'create'])->name('projectes.create');
        Route::post('projectes', [ProjecteController::class, 'store'])->name('projectes.store');
        Route::get('projectes/edit/{projecte}', [ProjecteController::class, 'edit'])->name('projectes.edit');
        Route::put('projectes/update/{projecte}', [ProjecteController::class, 'update'])->name('projectes.update');
        // EQUIP - Bloc A
        Route::post('projectes/{projecte}/equip', [ProjecteController::class, 'addDev'])->name('projectes.equip.add');
        Route::delete('projectes/{projecte}/equip/{user}', [ProjecteController::class, 'removeDev'])->name('projectes.equip.remove');
    });

    // ZONA TREBALL
    Route::middleware(['rol:ADMIN,GESTOR,DESENVOLUPADOR,CLIENT'])->group(function () {

        // PROJECTES
        Route::get('projectes/index', [ProjecteController::class, 'index'])->name('projectes.index');
        Route::get('projectes/{projecte}', [ProjecteController::class, 'show'])->name('projectes.show');

        // TICKETS (rutas estàtiques primer, dinàmiques al final)
        Route::get('tickets/index', [TicketController::class, 'index'])->name('tickets.index');
        Route::get('tickets/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('tickets', [TicketController::class, 'store'])->name('tickets.store');
        Route::get('tickets/edit/{ticket}', [TicketController::class, 'edit'])->name('tickets.edit');
        Route::put('tickets/update/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
        Route::post('tickets/{ticket}/assignar', [TicketController::class, 'assignar'])->name('tickets.assignar');
        Route::post('tickets/{ticket}/estat', [TicketController::class, 'canviarEstat'])->name('tickets.estat');
        Route::get('tickets/{ticket}/comentaris/create', [ComentariController::class, 'create'])->name('comentaris.create');
        Route::get('tickets/{ticket}/registre/create', [RegistreTempsController::class, 'create'])->name('registres.create');
        Route::get('tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

        // COMENTARI
        Route::post('comentaris', [ComentariController::class, 'store'])->name('comentaris.store');
        Route::delete('comentaris/{comentari}', [ComentariController::class, 'destroy'])->name('comentaris.destroy');

        // REGISTRE TEMPS - Bloc D
        Route::post('tickets/{ticket}/registre', [RegistreTempsController::class, 'store'])->name('registres.store');
        Route::delete('registres/{registreTemps}', [RegistreTempsController::class, 'destroy'])->name('registres.destroy');
    });
});

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
