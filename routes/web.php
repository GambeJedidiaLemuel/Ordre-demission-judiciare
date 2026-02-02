<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\FonctionnaireController;
use App\Http\Controllers\AprfoController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\TypeMissionController;
use App\Http\Controllers\OrdreMissionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FonctionnaireAuthController;
use App\Http\Controllers\FonctionnaireDashboardController;


Route::get('/fonctionnaire/login', [FonctionnaireAuthController::class, 'showLoginForm'])->name('fonctionnaire.login');
Route::post('/fonctionnaire/login', [FonctionnaireAuthController::class, 'login'])->name('Flogin');
Route::post('/fonctionnaire/logout', [FonctionnaireAuthController::class, 'logout'])->name('fonctionnaire.logout');


Route::middleware('auth:fonctionnaire')->prefix('fonctionnaire')->name('fonctionnaire.')->group(function () {
    Route::get('/dashboard', [FonctionnaireDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [FonctionnaireDashboardController::class, 'profil'])->name('profiles');
    Route::get('/ordres', [FonctionnaireDashboardController::class, 'ordres'])->name('ordres');
    Route::get('/ordres/{id}/download', [FonctionnaireDashboardController::class, 'download'])->name('ordres.download');
});


Route::get('/', [AuthController::class, "login"])->name("login");
Route::post('/', [AuthController::class, 'StoreLogin'])->name('handleLogin');

Route::get('/dashboard', [DashboardController::class,'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil
    Route::get('/profils', [ProfilController::class, 'index'])->name('profils.index');
    Route::get('/profils/create', [ProfilController::class, 'create'])->name('profils.create');
    Route::post('/profils', [ProfilController::class, 'store'])->name('profils.store');
    Route::get('/profils/{profil}', [ProfilController::class, 'show'])->name('profils.show');
    Route::get('/profils/{profil}/edit', [ProfilController::class, 'edit'])->name('profils.edit');
    Route::put('/profils/{profil}', [ProfilController::class, 'update'])->name('profils.update');
    Route::delete('/profils/{profil}', [ProfilController::class, 'destroy'])->name('profils.destroy');

    // Fonctionnaires
    Route::post('/fonctionnaires/import', [FonctionnaireController::class, 'import'])->name('fonctionnaires.import');
    Route::get('/fonctionnaires', [FonctionnaireController::class, 'index'])->name('fonctionnaires.index');
    Route::get('/fonctionnaires/create', [FonctionnaireController::class, 'create'])->name('fonctionnaires.create');
    Route::post('/fonctionnaires', [FonctionnaireController::class, 'store'])->name('fonctionnaires.store');
    Route::get('/fonctionnaires/{fonctionnaire}/edit', [FonctionnaireController::class, 'edit'])->name('fonctionnaires.edit');
    Route::put('/fonctionnaires/{fonctionnaire}', [FonctionnaireController::class, 'update'])->name('fonctionnaires.update');
    Route::delete('/fonctionnaires/{fonctionnaire}', [FonctionnaireController::class, 'destroy'])->name('fonctionnaires.destroy');

    // Association
    Route::get('/assoc', [AprfoController::class, 'index'])->name('assoc.index');
    Route::get('/assoc/create', [AprfoController::class, 'create'])->name('assoc.create');
    Route::post('/assoc', [AprfoController::class, 'store'])->name('assoc.store');
    Route::get('/assoc/{id}/edit', [AprfoController::class, 'edit'])->name('assoc.edit');
    Route::put('/assoc/{id}', [AprfoController::class, 'update'])->name('assoc.update');
    Route::delete('/assoc/{id}', [AprfoController::class, 'destroy'])->name('assoc.destroy');

    // Destinations
    Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
    Route::get('/destinations/create', [DestinationController::class, 'create'])->name('destinations.create');
    Route::post('/destinations', [DestinationController::class, 'store'])->name('destinations.store');
    Route::get('/destinations/{destination}/edit', [DestinationController::class, 'edit'])->name('destinations.edit');
    Route::put('/destinations/{destination}', [DestinationController::class, 'update'])->name('destinations.update');
    Route::delete('/destinations/{destination}', [DestinationController::class, 'destroy'])->name('destinations.destroy');

    // Type Missions
    Route::get('/typemissions', [TypeMissionController::class, 'index'])->name('typemissions.index');
    Route::get('/typemissions/create', [TypeMissionController::class, 'create'])->name('typemissions.create');
    Route::post('/typemissions', [TypeMissionController::class, 'store'])->name('typemissions.store');
    Route::get('/typemissions/{typemission}/edit', [TypeMissionController::class, 'edit'])->name('typemissions.edit');
    Route::put('/typemissions/{typemission}', [TypeMissionController::class, 'update'])->name('typemissions.update');
    Route::delete('/typemissions/{typemission}', [TypeMissionController::class, 'destroy'])->name('typemissions.destroy');

    // Ordres de mission
    Route::get('/ordremissions', [OrdreMissionController::class, 'index'])->name('ordremissions.index');
    Route::get('/ordremissions/create', [OrdreMissionController::class, 'create'])->name('ordremissions.create');
    Route::post('/ordremissions', [OrdreMissionController::class, 'store'])->name('ordremissions.store');
    Route::get('/ordremissions/{ordremission}/edit', [OrdreMissionController::class, 'edit'])->name('ordremissions.edit');
    Route::put('/ordremissions/{ordremission}', [OrdreMissionController::class, 'update'])->name('ordremissions.update');
    Route::delete('/ordremissions/{ordremission}', [OrdreMissionController::class, 'destroy'])->name('ordremissions.destroy');
    Route::get('/ordremissions/{id}/pdf', [OrdreMissionController::class, 'print'])->name('ordremissions.print');
});
