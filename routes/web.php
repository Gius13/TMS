<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CommessaController;
use App\Http\Controllers\ProduzioneController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\MagazzinoController;
use App\Http\Controllers\SpedizioneController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Rotte Pubbliche & Base (Auth)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // API e Index comuni
    Route::get('/commesse/{id}/tipi', [ProduzioneController::class, 'getTipi']);
    
    // MODIFICA EFFETTUATA QUI: Ora punta a ProduzioneController per calcolare il saldo
    Route::get('/tipi', [ProduzioneController::class, 'getTipi'])->name('tipi.index');
});

/*
|--------------------------------------------------------------------------
| Rotte Operative (Admin, Ufficio, Operaio)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,ufficio,operaio'])->group(function () {
    Route::get('/produzioni/create', [ProduzioneController::class, 'create'])->name('produzioni.create');
    Route::post('/produzioni', [ProduzioneController::class, 'store'])->name('produzioni.store');
    
    // Rotta Stampa Etichetta (Gestisce anche i parametri degli operatori scelti)
    Route::get('/produzioni/{id}/stampa-etichetta', [ProduzioneController::class, 'stampaEtichetta'])->name('produzioni.stampa');
});

/*
|--------------------------------------------------------------------------
| Gestione Ufficio & Admin (Visualizzazione e Inserimento)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,ufficio'])->group(function () {

    // Produzioni & Magazzino
    Route::get('/produzioni', [ProduzioneController::class, 'index'])->name('produzioni.index');
    Route::get('/magazzino', [MagazzinoController::class, 'index'])->name('magazzino.index');
    
    // Report PDF Produzione
    Route::get('/produzioni-pdf', [ProduzioneController::class, 'downloadPdf'])->name('produzioni.pdf');

    // Commesse (Solo Visualizzazione e Creazione)
    Route::resource('commesse', CommessaController::class)->only(['index', 'show', 'create', 'store'])->parameters([
        'commesse' => 'commessa'
    ]);

    // Spedizioni (Solo Visualizzazione e Creazione)
    Route::resource('spedizioni', SpedizioneController::class)->only(['index', 'create', 'store']);

    // Utenti (Solo Visualizzazione e Creazione)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
    });

    // Tipi (Solo Creazione)
    Route::get('/tipi/create', [TipoController::class, 'create'])->name('tipi.create');
    Route::post('/tipi', [TipoController::class, 'store'])->name('tipi.store');

    // API Logistica
    Route::get('/api/get-tipi/{commessa_id?}', [SpedizioneController::class, 'getTipi']);
    Route::get('/api/get-pedane-gruppi', [SpedizioneController::class, 'getPedaneGruppi']);
    Route::get('/api/pedane-disponibili/{tipo_id}/{commessa_id?}', [SpedizioneController::class, 'getPedaneDisponibili']);
});

/*
|--------------------------------------------------------------------------
| Azioni Protette (SOLO ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Utenti: Edit, Update, Delete, Password
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/users/{user}/reset-password', [UserController::class, 'resetPasswordForm'])->name('users.resetPasswordForm');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');
    });

    // Commesse: Edit, Update, Delete, Chiudi/Riapri
    Route::get('/commesse/{commessa}/edit', [CommessaController::class, 'edit'])->name('commesse.edit');
    Route::put('/commesse/{commessa}', [CommessaController::class, 'update'])->name('commesse.update');
    Route::delete('/commesse/{commessa}', [CommessaController::class, 'destroy'])->name('commesse.destroy');
    Route::post('/commesse/{commessa}/chiudi', [CommessaController::class, 'chiudi'])->name('commesse.chiudi');
    Route::post('/commesse/{commessa}/riapri', [CommessaController::class, 'riapri'])->name('commesse.riapri');

    // Produzioni: Edit, Update, Delete
    Route::get('/produzioni/{id}/edit', [ProduzioneController::class, 'edit'])->name('produzioni.edit');
    Route::patch('/produzioni/{id}', [ProduzioneController::class, 'update'])->name('produzioni.update');
    Route::delete('/produzioni/{id}', [ProduzioneController::class, 'destroy'])->name('produzioni.destroy');

    // Spedizioni: Delete
    Route::delete('/spedizioni/{spedizioni}', [SpedizioneController::class, 'destroy'])->name('spedizioni.destroy');

    // Tipi: Edit, Update, Delete
    Route::resource('tipi', TipoController::class)->except(['index', 'create', 'store'])->parameters([
        'tipi' => 'tipo'
    ]);
});

require __DIR__.'/auth.php';