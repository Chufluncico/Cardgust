<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\ProyectoItemController;




Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
*/

Route::middleware(['auth'])
    ->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/explore', [ExploreController::class, 'index'])
    ->name('explore');


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});


Route::middleware(['auth'])->group(function () {

    Route::post('/project', [ProyectoController::class, 'store'])
        ->name('proyectos.store');
        
    Route::get('/project/new', [ProyectoController::class, 'create'])
        ->name('proyectos.create');

    Route::get('/{user:username}/{proyecto:slug}', [ProyectoController::class, 'show'])
        ->name('proyectos.show');

    Route::get('/{user:username}/{proyecto:slug}/settings/{section}', [ProyectoController::class, 'edit'])
        ->name('proyectos.edit');

    Route::delete('/{user:username}/{proyecto:slug}/delete', [ProyectoController::class, 'destroy'])
    ->name('proyectos.destroy');

});



Route::middleware('auth')->group(function () {

    Route::get(
        '/{user:username}/{proyecto:slug}/decks/new',
        [ProyectoItemController::class, 'createDeck']
    )->name('mazos.create');

    Route::post(
        '/{proyecto:slug}/decks',
        [ProyectoItemController::class, 'storeDeck']
    )->name('mazos.store');

});


Route::middleware('auth')->group(function () {

    Route::get(
        '/{user:username}/{proyecto:slug}/glossaries/new',
        [ProyectoItemController::class, 'createGlossary']
    )->name('glosarios.create');

    Route::post(
        '/{proyecto:slug}/glossaries',
        [ProyectoItemController::class, 'storeGlossary']
    )->name('glosarios.store');

});
