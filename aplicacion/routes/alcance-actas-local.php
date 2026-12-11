<?php

use App\Http\Controllers\AlcanceActasLocalController;
use Illuminate\Support\Facades\Route;

Route::get('/mi-cuenta/alcance-actas/{empresa}', AlcanceActasLocalController::class)
    ->whereIn('empresa', ['prueba_ambito_a', 'prueba_ambito_b'])
    ->block(30, 10)->name('acceso.alcance-actas-local');
