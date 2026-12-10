# Supermercado

Proyecto de práctica con Laravel 12 para gestionar productos de un supermercado mediante SQL directo, Query Builder y Eloquent.

## Requisitos y puesta en marcha

- PHP 8.3.37 o superior con `pdo_mysql`
- Composer
- MySQL

```bash
composer install
```

Crea la base de datos `supermercado` en MySQL y configura las variables `DB_*` de `.env` para tu instalación. Después ejecuta:

```bash
php artisan migrate
php artisan serve
```

La migración `create_productos_table` crea la tabla `productos` y carga seis productos de ejemplo. La tabla incluye `nombre`, `seccion`, `precio`, `stock`, `fecha_caducidad` (nullable) y marcas de tiempo.

## Rutas

Las rutas de consulta y modificación devuelven JSON. Los endpoints de modificación usan `GET` porque así lo requiere el ejercicio.
`GET /` también devuelve un índice JSON con las rutas principales del API.

| Operación | Nivel 1: SQL directo | Nivel 2: Query Builder | Nivel 3: Eloquent |
|---|---|---|---|
| Listar | `GET /nivel1/productos` | `GET /nivel2/productos` | `GET /nivel3/productos` |
| Ver por ID | `GET /nivel1/productos/{id}` | `GET /nivel2/productos/{id}` | `GET /nivel3/productos/{id}` |
| Filtrar sección | `GET /nivel1/productos/filtro/{valor}` | `GET /nivel2/productos/filtro/{valor}` | `GET /nivel3/productos/filtro/{valor}` |
| Productos hasta un precio | `GET /nivel1/productos/baratos/{precio}` | `GET /nivel2/productos/baratos/{precio}` | — |
| Estadísticas | `GET /nivel1/productos/stats` | `GET /nivel2/stats` (`count`, `avg`, `max`, `min`) | — |
| Buscar texto | — | `GET /nivel2/productos/buscar/{texto}` | — |
| Insertar | `GET /nivel1/productos/insertar` | `GET /nivel2/productos/insertar` | `GET /nivel3/productos/insertar` |
| Actualizar precio | `GET /nivel1/productos/actualizar/{id}/{valor}` | `GET /nivel2/productos/actualizar/{id}/{valor}` | `GET /nivel3/productos/actualizar/{id}` |
| Eliminar | `GET /nivel1/productos/eliminar/{id}` | `GET /nivel2/productos/eliminar/{id}` | `GET /nivel3/productos/eliminar/{id}` |

Las búsquedas por texto de nivel 1 y 3 usan la sección exacta, por ejemplo `Lacteos`. La búsqueda del nivel 2 encuentra coincidencias parciales en el nombre o la sección.

## Comparación

| Aspecto | Nivel 1 (SQL directo) | Nivel 2 (Query Builder) | Nivel 3 (Eloquent) |
|---|---|---|---|
| Líneas para listar | 1 consulta SQL y 1 respuesta JSON | 1 llamada al builder y 1 respuesta JSON | 1 llamada al modelo y 1 respuesta JSON |
| ¿Escribir SQL? | Sí | No | No |
| Resultado interno | Filas como objetos `stdClass` | Colección de objetos `stdClass` | Colección de modelos `Producto` |
| Legibilidad | Explícita pero más verbosa | Concisa y flexible | Más expresiva para trabajar con modelos |
| Uso habitual | Consultas especiales o ajustes finos | Consultas y operaciones comunes | Aplicaciones organizadas alrededor de modelos y relaciones |

## Pruebas

```bash
php artisan test
```

Las pruebas usan SQLite en memoria; la aplicación local está configurada para MySQL mediante `.env`.
