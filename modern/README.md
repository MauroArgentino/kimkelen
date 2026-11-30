# Kimkëlen modernizado (Symfony 7.4 LTS)

Fork no oficial de [Kimkëlen](https://github.com/Desarrollo-CeSPI/kimkelen), desarrollado por CeSPI - UNLP.
Licencia GPL-2.0-or-later. Conserva los créditos y avisos de copyright del proyecto original.

Este directorio es la nueva aplicación. El código legacy de Symfony 1.2 se mantiene en el
raíz del repositorio solo como referencia y **no se ejecuta**.

## Requisitos (XAMPP, sin Docker)

- PHP >= 8.2 (verificado con PHP 8.2.12)
- Extensiones: `pdo_mysql`, `mbstring`, `xml`, `curl`, `intl`, `zip`, `gd`, `fileinfo`, `opcache`
- MariaDB / MySQL de XAMPP (verificado con MariaDB 10.11.13)
- Composer 2.x

## Puesta en marcha

```powershell
cd modern
composer install
```

Crear la base de datos `kimkelen_modern` en phpMyAdmin. La cadena de conexión está en `.env`:

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/kimkelen_modern?serverVersion=10.11.13-MariaDB&charset=utf8mb4"
```

Si tu MySQL tiene otra password, sobrescribí `DATABASE_URL` en `.env.local` (ese archivo no se versiona).

Servir con el servidor built-in de PHP:

```powershell
php -S 127.0.0.1:8000 -t public
```

O configurar un VirtualHost de Apache apuntando a `modern/public`.

Comandos útiles:

```powershell
php bin/console about
php bin/console debug:router
php bin/console doctrine:migrations:status
```

## Estado de la migración

- [x] Symfony 7.4 LTS + Composer
- [x] Doctrine ORM 3 / Migrations sobre MariaDB
- [x] Twig, Form, Validator y Security
- [x] Entidades generadas desde los 7 archivos `../config/*-schema.yml` (103 entidades, 154 relaciones)
- [x] Migración inicial con 103 tablas (`migrations/Version20261130000000.php`)
- [x] Importación de datos de catálogo desde `../data/fixtures` (84.666 registros)
- [x] Infraestructura de flavors: `demo`, `cnba`, `bba` (selección por `FLAVOR`; reglas de negocio pendientes)
- [ ] Reportes, API y UI módulo por módulo

Detalles del modelo y procedimiento de regeneración: [`docs/SCHEMA.md`](docs/SCHEMA.md).

Para recargar los catálogos:

```powershell
php bin\console app:load-fixtures --force --no-debug
```

El comando resuelve las referencias simbólicas de Propel (`country_id: Country_1`, etc.) a IDs reales. Omite las tablas de grupos/permisos de sfGuard y sus passwords; la autenticación se migrará con Symfony Security.

## Flavors

Un *flavor* es una personalización de Kimkëlen para una institución: plantillas,
traducciones, reglas de negocio y estilos propios. El legacy usaba la variable
`FLAVOR` (default `demo`) y el archivo `config/nc_flavor.yml`. Acá se conserva
la misma variable y se registran los tres flavors iniciales.

```powershell
php bin\console app:flavor            # muestra el activo y los disponibles
php bin\console app:flavor bba        # guarda FLAVOR=bba en .env.local
```

También están las rutas `/flavors` y `/flavors/{name}`. El cambio de flavor se
aplica al reiniciar el servidor. El port de las clases `behavior` y las
plantillas específicas de cada flavor es un trabajo posterior.
