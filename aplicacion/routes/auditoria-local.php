<?php

use App\Http\Controllers\AuditoriaLocalController;
use Illuminate\Support\Facades\Route;

Route::get('/mi-cuenta/auditoria-local', AuditoriaLocalController::class)
    ->block(30, 10)->name('acceso.auditoria-local');
