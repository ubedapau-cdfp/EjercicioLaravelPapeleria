<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Parte 2: Nivel 1

/* Ejercicio 2 */
/* a) Devolver todos los registros */
Route::get('/nivel1/articulos', function () {
    $articulos = DB::Select('SELECT * FROM articulos');
    return response()->json($articulos);
});

/* b) Devolver un registro por su ID */
Route::get('nivel1/articulos/{id}', function ($id) {
    $producto = DB::select('SELECT * FROM articulos WHERE id = ?', [$id]);
    if (empty($producto)) {
        return response()->json(['message' => 'Producto no encontrado'], 404);
    }
    return response()->json($producto[0]);
});

/* c) Filtrar por categoría */
Route::get('nivel1/articulos/filtro/{valor}', function ($valor) {
    $productos = DB::select('SELECT * FROM articulos WHERE categoria LIKE ?', ["%$valor%"]);
    return response()->json($productos);
});