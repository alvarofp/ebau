# Entorno Docker para Laravel (desarrollo local)

Infraestructura mínima con PHP 8.3-FPM, Nginx (`http://localhost:8080`) y PostgreSQL 17 con `pgvector`.

## Arrancar y detener

```bash
docker compose up -d --build
```

Para detener los contenedores:

```bash
docker compose down
```

## Crear el proyecto Laravel (si aún no existe)

Como la carpeta ya contiene los archivos de Docker, se crea en `/tmp/laravel` y se copia sin sobrescribir este `README.md`:

```bash
docker compose exec app sh -c 'composer create-project laravel/laravel /tmp/laravel && cp -rn /tmp/laravel/. /var/www/ && rm -rf /tmp/laravel'
```

Después, ajusta la conexión de base de datos en `.env`:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
```

Y ejecuta las migraciones iniciales:

```bash
docker compose exec app php artisan migrate
```

## Comandos habituales

```bash
# Artisan
docker compose exec app php artisan <comando>

# Composer
docker compose exec app composer <comando>
```
