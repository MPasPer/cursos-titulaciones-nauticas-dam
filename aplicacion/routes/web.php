<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');
require __DIR__.'/acceso-cursos.php';
require __DIR__.'/alcance-actas-local.php';
require __DIR__.'/auditoria-local.php';
require __DIR__.'/preparar-acta-local.php';
