<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\ProyectoItemController;
use App\Http\Controllers\GlosarioController;
use App\Http\Controllers\MazoController;
use App\Http\Controllers\CartaController;


Route::get('/', function () {
    return view('welcome');
})->name('home');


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


/* PROYECTOS */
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


/* MAZOS */
Route::middleware('auth')->group(function () {

    Route::get('/{user:username}/{proyecto:slug}/deck/new', [MazoController::class, 'create'])
        ->name('mazos.create');

    Route::post('/{user:username}/{proyecto:slug}/deck/store', [MazoController::class, 'store'])
        ->name('mazos.store');

    Route::get('/{user:username}/{proyecto:slug}/deck/{mazo}', [MazoController::class, 'show'])
        ->name('mazos.show');

    Route::get('/{user:username}/{proyecto:slug}/deck/{mazo:slug}/settings/{section}', [MazoController::class, 'edit'])
        ->name('mazos.edit');

    Route::get('/{user:username}/{proyecto:slug}/deck/{mazo}/design', [MazoController::class, 'showDesign'])
        ->name('mazos.showDesign');

});


/* CARTAS */
Route::middleware('auth')->group(function () {

    Route::get('/{user:username}/{proyecto:slug}/deck/{mazo:slug}/card/create', [CartaController::class, 'create'])
        ->name('cartas.create');

    Route::get('/{user:username}/{proyecto:slug}/deck/{mazo:slug}/{carta:slug}/edit', [CartaController::class, 'edit'])
        ->name('cartas.edit');

});


/* GLOSARIOS */
Route::middleware('auth')->group(function () {

    Route::get(
        '/{user:username}/{proyecto:slug}/glossarie/new',
        [GlosarioController::class, 'create']
    )->name('glosarios.create');

    Route::post(
        '/{user:username}/{proyecto:slug}/glossarie',
        [GlosarioController::class, 'store']
    )->name('glosarios.store');

    Route::get(
        '/{user:username}/{proyecto:slug}/glossarie/{glosario}',
        [GlosarioController::class, 'show']
    )->name('glosarios.show');

});
