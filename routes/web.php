<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Parte 2: Nivel 1 -  SQL directo (DB::select) */

/* Ejercicio 2 - Consultas básicas */
/* a) Devolver todos los registros */
Route::get('/nivel1/articulos', function () {
    $articulos = DB::Select('SELECT * FROM articulos');
    return response()->json($articulos);
});

/* b) Devolver un registro por su ID */
Route::get('/nivel1/articulos/{id}', function ($id) {
    $articulos = DB::select('SELECT * FROM articulos WHERE id = ?', [$id]);
    if (empty($articulos)) {
        return response()->json(['message' => 'Artículo no encontrado'], 404);
    }
    return response()->json($articulos[0]);
})->whereNumber('id');

/* c) Filtrar por categoría */
Route::get('/nivel1/articulos/filtro/{valor}', function ($valor) {
    $articulos = DB::select('SELECT * FROM articulos WHERE categoria LIKE ?', ["%$valor%"]);
    return response()->json($articulos);
});

/* Ejercicio 3 - Consultas con filtros */
 /* a) Registros con precio menor o igual el indicado, ordenados por ascendente */
 Route::get('/nivel1/articulos/baratos/{precio}', function ($precio) {
    $articulos = DB::select('SELECT * FROM articulos WHERE precio <=? ORDER BY precio ASC', [$precio]);
    return response()->json($articulos);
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

 /* Ejercicio 4 - Modificaciones */

 /* a) Insertar un nuevo registro */
 Route::get('/nivel1/articulos/insertar', function () {
    DB::insert('INSERT INTO articulos (nombre, marca, categoria, precio, stock, created_at, updated_at) 
                VALUES (:nombre, :marca, :categoria, :precio, :stock, :created_at, :updated_at)', 
                [
                    'nombre' => 'Goma de Borrar',
                    'marca' => 'Milan',
                    'categoria' => 'Borradores',
                    'precio' => 1.50,
                    'stock' => 100,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
    return response()->json(['message' => 'Articulo introducido con exito.']);
 });

 /* b) Modificar el campo numérico de un registro */
 Route::get('/nivel1/articulos/actualizar/{id}/{precio}', function ($id, $precio) {
    DB::update('UPDATE articulos SET precio = :precio, updated_at = :updated_at WHERE id = :id',
        [
            'precio' => $precio,
            'updated_at' => now(),
            'id' => $id
        ]
    );
    return response()->json(['message' => 'Precio actualizado con exito.']);
 });

 /* c) Eliminar un registro por su ID */
 Route::get('/nivel1/articulos/eliminar/{id}', function ($id) {
    DB::delete('DELETE FROM articulos WHERE id = ?', [$id]);
    return response()->json(['message' => 'Articulo eliminado con exito.']);
 });

 /* Parte 3: Nivel 2 - Query Builder (DB::table) */

 /* Ejercicio 5 - Reescribir con Query Builder */
 /* a) DB::table('tu_tabla')->get() */
 Route::get('/nivel2/articulos', function () {
    $articulos = DB::table('articulos')
    ->get();
    return response()->json($articulos);
 });

 /* b) Usar ->where()->first() */
 Route::get('/nivel2/articulos/{id}', function ($id) {
    $articulos = DB::table('articulos')
    ->where('id', $id)
    ->first();

    if (!$articulos) {
        return response()->json(['message' => 'Artículo no encontrado'], 404);
    }
    return response()->json($articulos);
 })->whereNumber('id');

 /* c) Usar ->where()->get() */
 Route::get('/nivel2/articulos/filtro/{valor}', function ($valor) {
    $articulos = DB::table('articulos')
    ->where('categoria', 'like', "%$valor%")
    ->get();
    return response()->json($articulos);
 });

 /* Ejercicio 6 - Consultas avanzadas con Query Builder */
 /* a) Devuelve JSON con: count, avg, max, min */
Route::get('/nivel2/articulos/stats', function () {
    $totalReg = DB::table('articulos')->count();
    $mediaCampNumeric = DB::table('articulos')->avg('precio');
    $maxCampNumeric = DB::table('articulos')->max('precio');
    $minCampNumeric = DB::table('articulos')->min('precio');

    return response()->json([
        'totalRegistros' => $totalReg,
        'mediaCampoNumerico' => round($mediaCampNumeric, 2),
        'maxCampoNumerico' => $maxCampNumeric,
        'minCampoNumerico' => $minCampNumeric
    ]);
});

/* b) Busca registros con LIKE */
Route::get('/nivel2/articulos/buscar/{texto}', function ($texto) {
    $articulos = DB::table('articulos')
    ->where('nombre', 'like', "%$texto%")
    ->orwhere('marca', 'like', "%$texto%")
    ->get();
    return response()->json($articulos);
});

/* Ejercicio 7 - Modificaciones con Query Builder */
/* a) Usar DB::table()->insert([...]) */
Route::get('/nivel2/articulos/insertar', function () {
    DB::Table('articulos')->insert([
        'nombre' => 'Goma de Borrar',
        'marca' => 'Milan',
        'categoria' => 'Borradores',
        'precio' => 1.50,
        'stock' => 100,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    return response()->json(['message' => 'Articulo introducido con exito.']);
});

/* b) Usa ->where()->update([...]) */
Route::get('/nivel2/articulos/actualizar/{id}/{valor}', function ($id, $valor) {
    DB::table('articulos')
    ->where('id', $id)
    ->update([
        'precio'=>$valor,
        'updated_at'=>now()
    ]);
    return response()->json(['message' => 'Precio actualizado con exito.']);
});

/* c) Usa ->where()->delete() */
Route::get('/nivel2/articulos/eliminar/{id}', function ($id) {
    DB::table('articulos')
    ->where('id', $id)
    ->delete();
    return response()->json(['message' => 'Articulo eliminado con exito.']);
});

/* Parte 4: Nivel 3 - Eloquent ORM */
/* Ejercicio 9 - Rutas con Eloquent */
use App\Models\Articulo;

/* a) TuModelo::all() */
Route::get('/nivel3/articulos', function() {
    $articulos = Articulo::all();
    return response()->json($articulos);
});

/* b) TuModelo::find($id) y TuModelo::findOrFail($id) */
/* Uso 1: TuModelo::find($id)
Route::get('/nivel3/articulos/{id}', function ($id) {
    $articulos = Articulo::find($id);
    if (!$articulos) {
        return response()->json(['message' => 'Artículo no encontrado'], 404);
    }
    return response()->json($articulos);
})->whereNumber('id'); 
*/

/* Uso 2: TuModelo::findOrFail($id)*/
Route::get('/nivel3/articulos/{id}', function ($id){
   $articulos = Articulo::findOrFail($id);
   return response()->json($articulos); 
})->whereNumber('id');

/* c) TuModelo::where(...)->get() */
Route::get('/nivel3/articulos/filtro/{valor}', function ($valor) {
    $articulos = Articulo::where('categoria', 'like', "%$valor%")
    ->get();
    return response()->json($articulos);
});

/* d) TuModelo::create([...]) */
Route::get('/nivel3/articulos/insertar', function () {
    $articulos = Articulo::create([
        'nombre' => 'Goma de Borrar',
        'marca' => 'Milan',
        'categoria' => 'Borradores',
        'precio' => 1.50,
        'stock' => 100,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    return response()->json(['message' => 'Articulo introducido con exito.']);
});

/* e) Buscar con find(), modificar atributos, ->save() */
Route::get('/nivel3/articulos/actualizar/{id}', function ($id) {
    $articulos = Articulo::find($id);
    if (!$articulos) {
        return response()->json(['message' => 'Articulo no encontrado'], 404);
    }
    $articulos->precio = 12.00;
    $articulos->updated_at = now();
    $articulos->save();
    return response()->json(['message' => 'Precio actualizado con exito.']);
});

/* f) Buscar con find() y ->delete() */
Route::get('/nivel3/articulos/eliminar/{id}', function ($id) {
    $articulos = Articulo::find($id);
    if (!$articulos) {
        return response()->json(['message' => 'Articulo no encontrado'], 404);
    }
    $articulos->delete();
    return response()->json(['message' => 'Articulo eliminado con exito.']);
});