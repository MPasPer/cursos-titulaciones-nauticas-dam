<?php

use App\Http\Controllers\AccesoCursosController;
use Illuminate\Support\Facades\Route;

Route::get('/acceso',[AccesoCursosController::class,'formulario'])->block(30,10)->name('acceso.formulario');
Route::post('/acceso',[AccesoCursosController::class,'iniciar'])->block(30,10)->name('acceso.iniciar');
Route::get('/mi-cuenta',[AccesoCursosController::class,'panel'])->block(30,10)->name('acceso.panel');
Route::post('/salir',[AccesoCursosController::class,'cerrar'])->block(30,10)->name('acceso.cerrar');

Route::post('/mi-cuenta/configurar-escritorio', [AccesoCursosController::class, 'configurarEscritorio'])
    ->block(30, 10)->name('acceso.escritorio.guardar');

Route::prefix('/empresas/{empresa}/personas')
    ->where(['empresa' => 'prueba_ambito_a|prueba_ambito_b'])
    ->controller(\App\Http\Controllers\PersonasLocalController::class)
    ->group(function () {
        Route::get('/', 'indice')->name('personas.indice');
        Route::post('/{id}/evidencias','evidencia')->whereNumber('id')->block(30,10)->name('personas.evidencia');
        Route::get('/{id}/evidencias/{evidencia}','adjunto')->whereNumber('id')->whereNumber('evidencia')->name('personas.adjunto');
        Route::get('/{id}/alumno','alumno')->whereNumber('id')->name('alumnos.ficha');
        Route::post('/{id}/alumno/{seccion}/{evidencia?}','guardarFichaAcademica')->whereNumber('id')->whereNumber('evidencia')
            ->where('seccion','academico|titulaciones')->block(30,10)->name('alumnos.guardar');
        Route::get('/{id}/instructor/titulaciones','titulacionesInstructor')->whereNumber('id')->name('instructores.titulaciones');
        Route::post('/{id}/instructor/{seccion}/{evidencia}','guardarFichaAcademica')->whereNumber('id')->whereNumber('evidencia')
            ->where('seccion','titulaciones')->block(30,10)->name('instructores.guardar');
        Route::get('/nueva', 'ficha')->name('personas.nueva');
        Route::get('/{id}', 'ficha')->whereNumber('id')->name('personas.ficha');
        Route::post('/{id}/consulta', 'seguimiento')->whereNumber('id')->block(30, 10)->name('personas.seguimiento');
        Route::post('/{id?}', 'guardar')->whereNumber('id')->block(30, 10)->name('personas.guardar');
    });

Route::match(['get','post'], '/empresas/{empresa}/recursos/{clase}/{id?}', \App\Http\Controllers\RecursosLocalController::class)
    ->whereIn('empresa',['prueba_ambito_a','prueba_ambito_b'])->whereIn('clase',['centros','buques'])
    ->whereNumber('id')->block(30,10)->name('recursos.ficha');

Route::controller(\App\Http\Controllers\ConfiguracionLocalController::class)->group(function () {
    Route::match(['get','post'],'/mi-cuenta/preferencias','personal')->block(30,10)->name('ajustes.personal');
    Route::match(['get','post'],'/mi-cuenta/orden-selector','selector')->block(30,10)->name('ajustes.selector');
    Route::match(['get','post'],'/administracion/empresas','empresas')->block(30,10)->name('ajustes.empresas');
});
Route::match(['get','post'],'/empresas/{empresa}/docencia/{persona?}',\App\Http\Controllers\DocenciaLocalController::class)
    ->whereNumber('persona')->block(30,10)->name('docencia.ficha');
Route::get('/empresas/{empresa}/transporte',[\App\Http\Controllers\DocenciaLocalController::class,'transporte'])->name('transporte.lista');

Route::get('/empresas-de-acceso',[AccesoCursosController::class,'empresasPublicas'])->name('acceso.empresas');

Route::get('/estado-de-acceso',[AccesoCursosController::class,'comprobarRecursos'])->name('acceso.recursos');
Route::get('/mi-cuenta/catalogos/{seccion}',[\App\Http\Controllers\ConfiguracionLocalController::class,'catalogos'])
    ->whereIn('seccion',['tipos','calendario'])->name('ajustes.catalogos');
Route::get('/empresas/{empresa}/plantillas',\App\Http\Controllers\CatalogoPlantillasController::class)->name('plantillas.catalogo');

Route::get('/titulaciones-de-portada',[AccesoCursosController::class,'titulosPortada'])->name('acceso.titulos-portada');

Route::match(['get','post'],'/mi-cuenta/tipos/{grupo}/mantenimiento',
    [\App\Http\Controllers\ConfiguracionLocalController::class,'mantenerTipos'])
    ->whereNumber('grupo')->block(30,10)->name('ajustes.tipos.mantener');

Route::prefix('/empresas/{empresa}/documentos/{entidad}/{registro}')
    ->where(['empresa'=>'prueba_ambito_a|prueba_ambito_b','entidad'=>'persona|alumno|instructor|centro|buque|acta','registro'=>'[0-9]+'])
    ->controller(\App\Http\Controllers\ArchivoDocumentalController::class)->group(function () {
        Route::get('/', 'indice')->name('archivo.indice');
        Route::post('/', 'guardar')->block(30,10)->name('archivo.guardar');
        Route::post('/clases','clase')->middleware('throttle:5,1')->block(30,10)->name('archivo.clase');
        Route::get('/{documento}','mostrar')->whereNumber('documento')->name('archivo.mostrar');
    });

Route::prefix('/empresas/{empresa}/plantillas')->controller(\App\Http\Controllers\CatalogoPlantillasController::class)
    ->group(function () {
        Route::post('/{id}/alumno/{seccion}/{evidencia?}','guardarFichaAcademica')->whereNumber('id')->whereNumber('evidencia')
            ->where('seccion','academico|titulaciones')->block(30,10)->name('alumnos.guardar');
        Route::get('/{id}/instructor/titulaciones','titulacionesInstructor')->whereNumber('id')->name('instructores.titulaciones');
        Route::post('/{id}/instructor/{seccion}/{evidencia}','guardarFichaAcademica')->whereNumber('id')->whereNumber('evidencia')
            ->where('seccion','titulaciones')->block(30,10)->name('instructores.guardar');
        Route::get('/nueva','ficha')->name('plantillas.nueva');
        Route::get('/{id}','ficha')->whereNumber('id')->name('plantillas.ficha');
        Route::post('/{id?}','guardar')->whereNumber('id')->middleware('throttle:15,1')->block(30,10)->name('plantillas.guardar');
    });

Route::match(['get','post'],'/empresas/{empresa}/actas/{acta}/fechas',\App\Http\Controllers\FechasActaController::class)
    ->whereNumber('acta')->block(30,10)->name('actas.fechas');

Route::get('/empresas/{empresa}/actas/buscar-codigo',\App\Http\Controllers\BuscarActasController::class)->name('actas.buscar-codigo');

Route::controller(\App\Http\Controllers\ConfiguracionLocalController::class)->group(function () {
    Route::get('/mi-cuenta/agenda', 'agenda')->name('agenda.datos');
    Route::match(['get','post'], '/mi-cuenta/preferencias/calendario', 'coloresAgenda')->name('agenda.colores');
});

Route::get('/empresas/{empresa}/actas/comprobar-identificadores',[\App\Http\Controllers\CrearActaLocalController::class,'comprobar'])->name('actas.identificadores');
