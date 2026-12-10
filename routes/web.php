<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Parte 2: Nivel 1

/* Ejercicio 2 - Consultas básicas */
/* a) Devolver todos los registros */
Route::get('/nivel1/articulos', function () {
    $articulos = DB::Select('SELECT * FROM articulos');
    return response()->json($articulos);
});

/* b) Devolver un registro por su ID */
Route::get('/nivel1/articulos/{id}', function ($id) {
    $producto = DB::select('SELECT * FROM articulos WHERE id = ?', [$id]);
    if (empty($producto)) {
        return response()->json(['message' => 'Producto no encontrado'], 404);
    }
    return response()->json($producto[0]);
})->whereNumber('id');

/* c) Filtrar por categoría */
Route::get('/nivel1/articulos/filtro/{valor}', function ($valor) {
    $productos = DB::select('SELECT * FROM articulos WHERE categoria LIKE ?', ["%$valor%"]);
    return response()->json($productos);
});

/* Ejercicio 3 - Consultas con filtros */
 /* a) Registros con precio menor o igual el indicado, ordenados por ascendente */
 Route::get('/nivel1/articulos/baratos/{precio}', function ($precio) {
    $productos = DB::select('SELECT * FROM articulos WHERE precio <=? ORDER BY precio ASC', [$precio]);
    return response()->json($productos);
 });

 /* b) Devuelve un JSON con: total de registros y media del campo numérico principal */
 Route::get('/nivel1/articulos/stats', function () {
    $totalReg = DB::select('SELECT COUNT(*) as total FROM articulos');
    $mediaCampNumeric = DB::select('SELECT ROUND(AVG(precio), 2) as media FROM articulos');
    return response()->json([
        'totalRegistros' => $totalReg[0]->total,
        'mediaCampoNumerico' => $mediaCampNumeric
    ]);
 });