<?php

use App\Http\Controllers\PrepararActaLocalController;
use Illuminate\Support\Facades\Route;

Route::match(['get', 'post'], '/empresas/{empresa}/actas/preparar', PrepararActaLocalController::class)
    ->whereIn('empresa', ['prueba_ambito_a', 'prueba_ambito_b'])
    ->block(30, 10)->name('actas.preparar.local');

Route::post('/empresas/{empresa}/actas', \App\Http\Controllers\CrearActaLocalController::class)
    ->whereIn('empresa', ['prueba_ambito_a', 'prueba_ambito_b'])
    ->block(30, 10)->name('actas.crear.local');

Route::get('/empresas/{empresa}/actas/borradores/{acta?}', \App\Http\Controllers\BorradoresActaLocalController::class)
    ->whereIn('empresa', ['prueba_ambito_a', 'prueba_ambito_b'])
    ->whereNumber('acta')->block(30, 10)->name('actas.borradores.local');

Route::match(['get', 'post'], '/empresas/{empresa}/actas/borradores/{acta}/centros', \App\Http\Controllers\CentroActaLocalController::class)
    ->whereIn('empresa', ['prueba_ambito_a', 'prueba_ambito_b'])->whereNumber('acta')
    ->block(30, 10)->name('actas.centros.local');

Route::post('/empresas/{empresa}/actas/borradores/{acta}/titulo', \App\Http\Controllers\BorradoresActaLocalController::class)
    ->whereIn('empresa', ['prueba_ambito_a', 'prueba_ambito_b'])
    ->whereNumber('acta')->block(30, 10)->name('actas.completar-titulo.local');

Route::match(['get','post'], '/empresas/{empresa}/actas/borradores/{acta}/planificacion',
    \App\Http\Controllers\PlanificacionBorradorController::class)
    ->whereIn('empresa',['prueba_ambito_a','prueba_ambito_b'])->whereNumber('acta')
    ->block(30,10)->name('actas.planificacion.local');

Route::match(['get','post'], '/empresas/{empresa}/actas/decision/{acta}',
    \App\Http\Controllers\DecisionActaLocalController::class)
    ->whereIn('empresa',['prueba_ambito_a','prueba_ambito_b'])->whereNumber('acta')
    ->block(30,10)->name('actas.decision.local');

Route::get('/empresas/{empresa}/actas/abiertas', [\App\Http\Controllers\DecisionActaLocalController::class,'abiertas'])
    ->whereIn('empresa',['prueba_ambito_a','prueba_ambito_b'])->name('actas.abiertas.local');

Route::match(['get','post'], '/empresas/{empresa}/actas/{acta}/alumnado',
    \App\Http\Controllers\AlumnadoActaLocalController::class)
    ->whereIn('empresa',['prueba_ambito_a','prueba_ambito_b'])->whereNumber('acta')
    ->block(30,10)->name('actas.alumnado.local');
