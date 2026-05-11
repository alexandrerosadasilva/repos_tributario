<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CnaeController;
use App\Http\Controllers\DreClienteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegimeController;
use App\Http\Controllers\SimplesNacionalController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('clientes', ClienteController::class);
    Route::resource('dre-clientes', DreClienteController::class);
    Route::resource('cnaes', CnaeController::class);
    Route::resource('regimes', RegimeController::class);
    Route::resource('simples-nacional', SimplesNacionalController::class);

    Route::get('/clientes/{cliente}/regime', [SimplesNacionalController::class, 'clienteRegime'])
        ->name('simples-nacional.cliente-regime');
    Route::post('/clientes/{cliente}/regime', [SimplesNacionalController::class, 'salvarClienteRegime'])
        ->name('simples-nacional.salvar-cliente-regime');
    Route::get('/clientes/{cliente}/calculadora', [SimplesNacionalController::class, 'calculadora'])
        ->name('simples-nacional.calculadora');
    Route::post('/clientes/{cliente}/simulador', [SimplesNacionalController::class, 'simulador'])
        ->name('simples-nacional.simulador');
    Route::post('/clientes/{cliente}/simulador-customizado', [SimplesNacionalController::class, 'simuladorCustomizado'])
        ->name('simples-nacional.simulador-customizado');
    Route::get('/clientes/{cliente}/historico', [SimplesNacionalController::class, 'historico'])
        ->name('simples-nacional.historico');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
