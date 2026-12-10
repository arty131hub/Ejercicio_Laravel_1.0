<?php

use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'api' => 'Supermercado',
        'endpoints' => [
            'nivel1' => '/nivel1/productos',
            'nivel2' => '/nivel2/productos',
            'nivel3' => '/nivel3/productos',
        ],
    ]);
});

Route::prefix('nivel1/productos')->group(function () {
    Route::get('/', fn () => response()->json(DB::select('SELECT * FROM productos')));
    Route::get('/stats', function () {
        $stats = DB::selectOne('SELECT COUNT(*) AS total, AVG(precio) AS media_precio FROM productos');

        return response()->json($stats);
    });
    Route::get('/baratos/{precio}', fn (string $precio) => response()->json(
        DB::select('SELECT * FROM productos WHERE precio <= ? ORDER BY precio ASC', [$precio])
    ));
    Route::get('/filtro/{valor}', fn (string $valor) => response()->json(
        DB::select('SELECT * FROM productos WHERE seccion = ?', [$valor])
    ));
    Route::get('/insertar', function () {
        $now = now()->toDateTimeString();

        return response()->json([
            'insertado' => DB::insert(
                'INSERT INTO productos (nombre, seccion, precio, stock, fecha_caducidad, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                ['Galletas de avena', 'Desayuno', 2.65, 20, '2027-05-10', $now, $now]
            ),
        ], 201);
    });
    Route::get('/actualizar/{id}/{valor}', function (int $id, string $valor) {
        $updated = DB::update('UPDATE productos SET precio = ?, updated_at = ? WHERE id = ?', [
            $valor,
            now()->toDateTimeString(),
            $id,
        ]);

        return response()->json(['actualizados' => $updated]);
    })->whereNumber('id');
    Route::get('/eliminar/{id}', fn (int $id) => response()->json([
        'eliminados' => DB::delete('DELETE FROM productos WHERE id = ?', [$id]),
    ]))->whereNumber('id');
    Route::get('/{id}', fn (int $id) => response()->json(
        DB::selectOne('SELECT * FROM productos WHERE id = ?', [$id])
    ))->whereNumber('id');
});

Route::prefix('nivel2/productos')->group(function () {
    Route::get('/', fn () => response()->json(DB::table('productos')->get()));
    Route::get('/baratos/{precio}', fn (string $precio) => response()->json(
        DB::table('productos')->where('precio', '<=', $precio)->orderBy('precio')->get()
    ));
    Route::get('/filtro/{valor}', fn (string $valor) => response()->json(
        DB::table('productos')->where('seccion', $valor)->get()
    ));
    Route::get('/buscar/{texto}', fn (string $texto) => response()->json(
        DB::table('productos')
            ->where('nombre', 'like', "%{$texto}%")
            ->orWhere('seccion', 'like', "%{$texto}%")
            ->get()
    ));
    Route::get('/insertar', function () {
        return response()->json([
            'insertado' => DB::table('productos')->insert([
                'nombre' => 'Tomate triturado 400g',
                'seccion' => 'Despensa',
                'precio' => 1.25,
                'stock' => 32,
                'fecha_caducidad' => '2027-11-15',
                'created_at' => now(),
                'updated_at' => now(),
            ]),
        ], 201);
    });
    Route::get('/actualizar/{id}/{valor}', function (int $id, string $valor) {
        $updated = DB::table('productos')->where('id', $id)->update([
            'precio' => $valor,
            'updated_at' => now(),
        ]);

        return response()->json(['actualizados' => $updated]);
    })->whereNumber('id');
    Route::get('/eliminar/{id}', fn (int $id) => response()->json([
        'eliminados' => DB::table('productos')->where('id', $id)->delete(),
    ]))->whereNumber('id');
    Route::get('/{id}', fn (int $id) => response()->json(
        DB::table('productos')->where('id', $id)->first()
    ))->whereNumber('id');
});

Route::get('/nivel2/stats', function () {
    $stats = DB::table('productos')
        ->selectRaw('COUNT(*) AS count, AVG(precio) AS avg, MAX(precio) AS max, MIN(precio) AS min')
        ->first();

    return response()->json($stats);
});

Route::prefix('nivel3/productos')->group(function () {
    Route::get('/', fn () => response()->json(Producto::all()));
    Route::get('/filtro/{valor}', fn (string $valor) => response()->json(
        Producto::where('seccion', $valor)->get()
    ));
    Route::get('/insertar', fn () => response()->json(Producto::create([
        'nombre' => 'Aceite de oliva 500ml',
        'seccion' => 'Despensa',
        'precio' => 6.90,
        'stock' => 12,
        'fecha_caducidad' => '2027-12-01',
    ]), 201));
    Route::get('/actualizar/{id}', function (int $id) {
        $producto = Producto::find($id);

        if ($producto === null) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $producto->precio = 5.95;
        $producto->save();

        return response()->json($producto);
    })->whereNumber('id');
    Route::get('/eliminar/{id}', function (int $id) {
        $producto = Producto::find($id);

        if ($producto === null) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $producto->delete();

        return response()->json(['eliminado' => true]);
    })->whereNumber('id');
    Route::get('/{id}', fn (int $id) => response()->json(Producto::findOrFail($id)))
        ->whereNumber('id');
});
