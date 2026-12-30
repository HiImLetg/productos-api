# Gestión de productos — API

Backend Laravel 12 y SQLite. Requiere PHP 8.2+, Composer y la extensión PDO SQLite.

```powershell
composer install
Copy-Item .env.example .env
New-Item -ItemType File database/database.sqlite
php artisan key:generate
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Ejecuta los pasos de configuración de .env y SQLite una vez en una copia nueva. El servidor escucha en http://127.0.0.1:8000. La aplicación Angular usa un proxy de desarrollo para las solicitudes /api.

| Método | Ruta | Operación |
|---|---|---|
| GET | /api/products | Listar |
| POST | /api/products | Crear |
| GET | /api/products/{id} | Consultar |
| PUT o PATCH | /api/products/{id} | Actualizar |
| DELETE | /api/products/{id} | Eliminar |

Envía `Accept: application/json` y, para crear o editar, `Content-Type: application/json`.

```json
{"sku":"TEC-01","name":"Teclado","description":"Con cable","price":"29.90","stock":12}
```

La API es para la demostración local y funciona sin autenticación.
