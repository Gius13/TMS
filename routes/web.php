<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Tipo;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CommessaController;
use App\Http\Controllers\ProduzioneController;
use App\Http\Controllers\TipoController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Registrazione primo admin
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/register', function () {

        if (User::count() > 0) {
            abort(403);
        }

        return view('auth.register');

    })->name('register');

});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Admin Area
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('users', UserController::class);

        Route::get('users/{user}/reset-password',
            [UserController::class, 'resetPasswordForm'])
            ->name('users.resetPasswordForm');

        Route::post('users/{user}/reset-password',
            [UserController::class, 'resetPassword'])
            ->name('users.resetPassword');

});


/*
|--------------------------------------------------------------------------
| Tipi (solo admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])->group(function () {

    Route::resource('tipi', TipoController::class);

});


/*
|--------------------------------------------------------------------------
| API supporto produzioni
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/commesse/{id}/tipi',
        [ProduzioneController::class, 'getTipi']);

});


/*
|--------------------------------------------------------------------------
| PRODUZIONI - SOLO ADMIN può vedere lista
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/produzioni',
        [ProduzioneController::class, 'index'])
        ->name('produzioni.index');

    Route::delete('/produzioni/{id}',
        [ProduzioneController::class, 'destroy'])
        ->name('produzioni.destroy');

});


/*
|--------------------------------------------------------------------------
| PRODUZIONI - ADMIN + OPERAI possono inserire
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,operaio'])->group(function () {

    Route::get('/produzioni/create',
        [ProduzioneController::class, 'create'])
        ->name('produzioni.create');

    Route::post('/produzioni',
        [ProduzioneController::class, 'store'])
        ->name('produzioni.store');

});


/*
|--------------------------------------------------------------------------
| Commesse
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('commesse', CommessaController::class);

    Route::post('/commesse/{commessa}/chiudi',
        [CommessaController::class, 'chiudi'])
        ->name('commesse.chiudi');

    Route::post('/commesse/{commessa}/riapri',
        [CommessaController::class, 'riapri'])
        ->name('commesse.riapri');

});


require __DIR__.'/auth.php';
