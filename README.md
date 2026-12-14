#  Ejercicio: Papelería — Acceso a Datos en Laravel 12

Ejercicio de prácticas de acceso y manipulación de datos en **Laravel 12** utilizando MySQL e implementando un CRUD completo sobre la tabla `articulos` mediante tres enfoques distintos: **SQL directo**, **Query Builder** y **Eloquent ORM**.

## Índice
* [Base de datos](#estructura-de-la-base-de-datos)
* [Instalación](#instalación-y-puesta-en-marcha)
* [Tabla comparativa](#comparación-de-los-3-niveles)

## Estructura de la Base de Datos

* **Tabla:** `articulos`
* **Modelo:** `App\Models\Articulo`
* **Campos:** `id`, `nombre`, `marca`, `categoria`, `precio`, `stock`, `created_at`, `updated_at`

## Instalación y puesta en marcha

1. Clonamos el repositorio e instalamos las dependencias:
   ```bash
   git clone https://github.com/ubedapau-cdfp/EjercicioLaravelPapeleria.git
   cd EjercicioLaravelPapeleria
   composer install
   ```
2. Configuramos el .env con las credenciales de la base de datos (conexión por MySQL) 
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
    En el `.env`, descomenta y ajusta estas líneas:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=papeleria
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Ejecutamos las migraciones, respondiendo 'yes' si te pide crear nueva BD
   ```bash
   php artisan migrate
   ```
4. Ejecutamos en navegador según tu servidor (Laragon, XAMPP, etc.) y procedemos a probarlo.
```bash
php artisan serve
```
```bash
http://localhost:8000/nivel1/articulos
```


## Comparación de los 3 niveles

| Aspecto | Nivel 1 (SQL directo) | Nivel 2 (Query Builder) | Nivel 3 (Eloquent) |
|---|---|---|---|
| **¿Cuántas líneas necesitas para listar todos?** | 4 líneas de ruta, de las que 1 es la consulta: `DB::select('SELECT * FROM articulos')`. | 5 líneas de ruta, de las que 2 son la consulta: `DB::table('articulos')` y `->get()`. Si lo escribes en una sola línea, quedan 4. | 4 líneas de ruta, de las que 1 es la consulta: `Articulo::all()`. Además hace falta el modelo `Articulo.php`, que se crea una sola vez y se reutiliza. |
| **¿Necesitas escribir SQL?** | Sí, la sentencia completa a mano (`SELECT`, `WHERE ... LIKE ?`, `ORDER BY`, `INSERT`, `UPDATE`, `DELETE`). | No. Usas métodos encadenados (`table`, `where`, `get`, `insert`, `update`, `delete`) y Laravel genera el SQL. | No. Métodos del modelo (`all`, `find`, `findOrFail`, `where`, `create`, `save`, `delete`), sin pensar en tablas ni consultas. |
| **¿Qué devuelve: arrays u objetos?** | Un **array de objetos** `stdClass`. Por eso en `stats` accedes con `$totalReg[0]->total`, y para un solo registro devuelves `$articulos[0]`. | Una **Collection de objetos** `stdClass` con `get()`, y un objeto `stdClass` suelto con `first()`. Los agregados (`count`, `avg`, `max`, `min`) devuelven directamente un valor. | Una **Collection de modelos `Articulo`** con `all()` y `get()`, y un modelo con `find()`, que devuelve `null` si no existe. `findOrFail()` lanza un 404 automático. |
| **¿Cuál te parece más legible?** | El menos legible: mezcla cadenas SQL con PHP, hay que acordarse de los `?` o `:parámetros` y el `INSERT` es largo. | Bastante legible, porque la cadena `where()->get()` se lee de forma natural, aunque sigue siendo "hablar con la tabla". | El más legible: `Articulo::all()` y `Articulo::create([...])` son cortos y expresivos. En `actualizar` y `eliminar`, buscar el objeto y hacer `->save()` o `->delete()` resulta muy claro. |
| **¿Cuál usarías en un proyecto real? ¿Por qué?** | Casi nunca. Solo para consultas muy específicas o críticas de rendimiento, y siempre con parámetros para evitar inyección SQL. | En informes, estadísticas o consultas complejas con varias tablas, donde Eloquent resulta pesado. | **Eloquent** como opción por defecto: código corto y fácil de mantener, protección frente a inyección SQL, `findOrFail` para los 404 y base para relaciones entre modelos. |
