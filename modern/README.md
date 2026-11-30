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
- [x] Infraestructura de flavors: `demo`, `cnba`, `bba` (selección por `FLAVOR`)
- [x] Certificado analítico del flavor `demo` (ruta, behaviour y plantilla)
- [x] Login con usuarios sfGuard + layout legacy de `demo`
- [x] Módulo Alumnos (listado/búsqueda, legajo e historia académica)
- [x] API JSON de Alumnos con paginación, DTOs y contrato OpenAPI
- [x] Tests funcionales del contrato de la API
- [x] SPA React sobre la API (flag `SPA_ENABLED`, legacy sigue siendo default)
- [x] Menú legacy (`apps/backend/config/menu.yml`) compartido por Twig, API y SPA
- [x] Módulo Años lectivos (listado, detalle y API) con la misma lógica
- [x] Módulo Planes de estudio (listado, detalle por año y API)
- [x] Módulo Materias (listado, detalle con planes y API)
- [x] Módulo Usuarios (listado, detalle y API, solo administradores)
- [x] Módulo Aulas (listado, detalle con recursos y API)
- [ ] Reportes y UI módulo por módulo

Detalles del modelo y procedimiento de regeneración: [`docs/SCHEMA.md`](docs/SCHEMA.md).

Para recargar los catálogos:

```powershell
php bin\console app:load-fixtures --force --no-debug
```

El comando resuelve las referencias simbólicas de Propel (`country_id: Country_1`, etc.) a IDs reales. Omite las tablas de grupos/permisos de sfGuard; los passwords se importan hasheados con el hasher de Symfony.

Si recargás fixtures, volvé a crear el alumno demo con `php bin\console app:seed-analytic-demo`.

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
aplica al reiniciar el servidor.

### Analítico del flavor demo

Se portó el primer dominio: el certificado analítico. El patrón del legacy
`BaseAnalyticalBehaviour -> DefaultAnalyticalBehaviour -> DemoAnalyticalBehaviour`
se conserva con `AbstractAnalyticBehaviour` y una clase por flavor; el factory
elige la clase según `FLAVOR`.

```powershell
php bin\console app:seed-analytic-demo
```

Eso crea una carrera, un estudiante, tres materias aprobadas y su inscripción
al año lectivo, de forma idempotente. Después abrí `/student/1/analytical`.
La plantilla y los CSS (`analytics.css` y `print-analytics.css`) vienen de
`flavors/demo/web/css/`.

Los flavors `cnba` y `bba` usan hoy el comportamiento por defecto; sus reglas
específicas siguen pendientes.

## Login y look legacy

Todo lo que no sea `/login` o un asset exige sesión. El layout es el de
`flavors/demo/templates/layout.php`, con sus CSS, imágenes y JS copiados a
`public/`. Las páginas actuales ya extienden `base.html.twig`.

Usuarios migrados (el `@` de los fixtures se usa solo para escapar el YAML y
no forma parte del password):

| Usuario | Password | Rol |
|---|---|---|
| `admin` | `dm1n1strad0r` | `ROLE_ADMIN` |
| `desarrollo` | `desarrollo` | `ROLE_ADMIN` |
| `preceptor` | `pr3c3pt0r` | `ROLE_USER` |
| `profesor` | `pr0f3s0r` | `ROLE_USER` |

Los grupos/credenciales del legacy todavía no se mapean a permisos finos.
El menú superior se deriva de `apps/backend/config/menu.yml` (ver más abajo).

## Módulo Alumnos

Rutas con el mismo layout legacy:

| Ruta | Contenido |
|---|---|
| `/student` | Listado con búsqueda por apellido, nombre, legajo o documento (`?query=`) |
| `/student/{id}` | Legajo: datos personales, carreras y materias aprobadas |
| `/student/{id}/history` | Historia académica por año lectivo, con estado y materias |

El listado y la ficha replican los parciales `_student_info.php` y `_careers.php`;
la historia toma los estados de `lib/reference/StudentCareerSchoolYearStatus.class.php`.
Las consultas que antes estaban en los `Peer` de Propel pasaron a
`src/Service/StudentService.php`. Todavía no se portaron las acciones de alta,
inscripción a carrera/año, baja ni edición.

## Módulo Años lectivos

Rutas con el mismo layout legacy:

| Ruta | Contenido |
|---|---|
| `/school-years` | Listado de años lectivos con vigencia, cierre y totales |
| `/school-years/{id}` | Detalle: carreras del año y cursos con división y cupo |

El listado replica el generador `schoolyear` (`year`, `is_active`,
`is_closed`). El detalle agrega las carreras del año (`career_school_year`) y
los cursos (`course`) sin implementar todavía el alta ni el cambio de vigencia.
Las consultas están en `src/Service/SchoolYearService.php` y los DTOs en
`src/Api/Dto/`. El ítem legacy `schoolyear/index` del menú ya apunta a
`/school-years`; `schoolyear/new` sigue oculto porque la edición no está portada.

## Módulo Planes de estudio

Rutas con el mismo layout legacy:

| Ruta | Contenido |
|---|---|
| `/careers` | Listado de carreras/planes con años, materias, alumnos y orientaciones |
| `/careers/{id}` | Detalle del plan: materias por año, orientación y correlativas |

El listado replica el generador `career` (`career_name`, `plan_name`,
`quantity_years` y el parcial `_orientations.php`). El detalle sigue el orden de
años de `_studyYear.php`: agrupa `career_subject` por año, muestra la orientación
y las correlativas (`correlative`) y marca las materias que exigen año anterior.
Las consultas están en `src/Service/CareerService.php` y los DTOs en
`src/Api/Dto/`. El ítem legacy `career/index` del menú ya apunta a `/careers`;
`career/new` sigue oculto porque el alta no está portada.

## Módulo Materias

Rutas con el mismo layout legacy:

| Ruta | Contenido |
|---|---|
| `/subjects` | Listado de materias con cantidad de planes y cursos |
| `/subjects/{id}` | Detalle: planes de estudio que incluyen la materia |

El listado replica el generador `subject` (`name`, `fantasy_name`) y agrega los
totales derivados. El detalle es una vista de lectura nueva que reutiliza
`career_subject` para mostrar carrera, plan, año y orientación. Las consultas
están en `src/Service/SubjectService.php` y los DTOs en `src/Api/Dto/`. El ítem
legacy `subject/index` del menú ya apunta a `/subjects`; `subject/new` sigue
oculto porque el alta no está portada.

## Módulo Usuarios

Rutas con el mismo layout legacy, restringidas a `ROLE_ADMIN`:

| Ruta | Contenido |
|---|---|
| `/users` | Listado de usuarios con estado, rol y cambio de contraseña pendiente |
| `/users/{id}` | Detalle de un usuario |

El listado y el detalle adaptan el generador `sfGuardUser` a una vista de solo
lectura. Como los grupos y permisos de sfGuard no se importaron a la base, los
roles se derivan de `is_super_admin` (`ROLE_ADMIN` + `ROLE_USER` o solo
`ROLE_USER`) y el detalle no muestra grupos. Las consultas están en
`src/Service/UserService.php` y los DTOs en `src/Api/Dto/`. El ítem legacy
`sfGuardUser/index` del menú ya apunta a `/users`; el alta, la edición y la
activación siguen sin portarse.

## Módulo Aulas

Rutas con el mismo layout legacy:

| Ruta | Contenido |
|---|---|
| `/classrooms` | Listado de aulas con su capacidad |
| `/classrooms/{id}` | Detalle del aula y sus recursos |

El listado replica `classroom` (`name`, `seat_number`) y el detalle agrega los
recursos desde la tabla intermedia `classroom_resources`. El calendario semanal
y el alta/edición todavía no están portados. Las consultas están en
`src/Service/ClassroomService.php` y los DTOs en `src/Api/Dto/`. El ítem legacy
`classroom/index` del menú ya apunta a `/classrooms`. La pantalla y la API están
abiertas a cualquier usuario autenticado (credencial `show_classroom`), aunque
el menú legacy agrupa Aulas bajo Administración y esa sección solo aparece para
administradores por las otras credenciales del grupo.

## API JSON (capa moderna, primer corte)

Es de solo lectura y usa la misma sesión del login (`cookie PHPSESSID`). Sin
sesión responde `401` con `{"error":{"code":401,"message":…}}`; un id inexistente
responde `404` con el mismo formato.

| Endpoint | Respuesta |
|---|---|
| `GET /api/students?query=&page=1&limit=20` | `{data, page, limit, total, pages}`; `limit` máximo 100 |
| `GET /api/students/{id}` | Legajo, carreras y cantidad de materias aprobadas |
| `GET /api/students/{id}/history` | Array de años lectivos con estado y materias |
| `GET /api/students/{id}/analytical` | Analítico calculado por el flavour activo |
| `GET /api/school-years` | `{data}` con años lectivos y sus totales |
| `GET /api/school-years/{id}` | Detalle del año con carreras y cursos |
| `GET /api/careers?query=` | `{data}` con planes, totales y orientaciones |
| `GET /api/careers/{id}` | Detalle del plan con materias agrupadas por año |
| `GET /api/subjects?query=` | `{data}` con materias y totales de planes/cursos |
| `GET /api/subjects/{id}` | Detalle de la materia y planes que la incluyen |
| `GET /api/users?query=` | `{data}` con usuarios y roles; requiere `ROLE_ADMIN` |
| `GET /api/users/{id}` | Detalle del usuario; requiere `ROLE_ADMIN` |
| `GET /api/classrooms?query=` | `{data}` con aulas y capacidad |
| `GET /api/classrooms/{id}` | Detalle del aula y sus recursos |

Contrato OpenAPI: `/openapi.json`. Visor Swagger UI: `/api-docs` (ambos públicos).

Las respuestas salen de DTOs en `src/Api/Dto/` serializados con
`symfony/serializer`; las entidades Doctrine nunca se exponen directamente.
Las consultas están en `src/Api/StudentApiService.php`,
`src/Service/SchoolYearService.php`, `src/Service/CareerService.php`,
`src/Service/SubjectService.php`, `src/Service/UserService.php` y
`src/Service/ClassroomService.php`; la primera reutiliza `StudentService` y el
behaviour del analítico. Esto es lo que consume la SPA: el HTML legacy y la API
comparten la misma lógica de negocio.

## Interfaz moderna (SPA)

La SPA vive en `frontend/` (React + TypeScript + Vite + Tailwind) y consume
solo los endpoints anteriores. No tiene estado propio del lado servidor: la
sesión es la del login legacy y las peticiones usan `credentials: 'same-origin'`.

El default sigue siendo la vista legacy. Para habilitarla:

```powershell
# .env.local (ignorado por git)
SPA_ENABLED=1
```

Ponelo en el archivo, no solo como variable de shell: Symfony Dotenv prioriza
los valores de `.env.local` sobre los exportados al proceso.

Después, entrá a `/app`. Las rutas internas son `/app/students`,
`/app/students/{id}`, `/app/school-years`, `/app/school-years/{id}`,
`/app/careers` y `/app/careers/{id}`, `/app/subjects` y `/app/subjects/{id}`,
`/app/classrooms` y `/app/classrooms/{id}`, `/app/users` y `/app/users/{id}`;
`SpaController` devuelve el mismo `index.html` para que los refresh funcionen,
y los assets hashed se sirven desde `/spa/assets/`.

Para regenerar el build que se publica (ya incluido en `public/spa/`):

```powershell
cd frontend
npm install
npm run build
```

Si la SPA está activa, el menú legacy muestra un link a “Interfaz moderna”. Si
está desactivada, `/app` redirige a `/student`.

## Menú compartido

La fuente del menú es `../apps/backend/config/menu.yml`, sin duplicarlo.
`src/Menu/MenuService.php` lo normaliza (el legacy usa `@rutas` sin comillas y
una expresión PHP para el helpdesk), descarta los módulos todavía no portados y
mapea las credenciales sfGuard a `ROLE_USER`/`ROLE_ADMIN`.

El mismo resultado se consume en tres lugares:

- layout legacy: función Twig `menu_items()` en `templates/base.html.twig`;
- API: `GET /api/menu` (autenticada, documentada en `/openapi.json`);
- SPA: la cabecera la obtiene al cargar y filtra el link a `/app`.

Además de las entradas legacy visibles (`Inicio`, `Alumnos › Listado de
alumnos`, `Académica › Años lectivos`, `Académica › Plan de estudios`, `Académica ›
Materias`, `Administración › Datos de referencia › Aulas`, `Seguridad › Usuarios`,
Ayuda),
se agregan Flavors, Analítico demo, API JSON y, si está activo, Interfaz
moderna.

## Tests

Los tests funcionales viven en `tests/Api/StudentApiTest.php` y cubren 401/404,
paginación, búsqueda, legajo, historia, analítico y el spec OpenAPI.
`tests/Api/MenuApiTest.php` verifica el menú derivado del YAML legacy y que el
layout Twig lo usa. `tests/Api/SchoolYearApiTest.php` cubre el contrato de años
lectivos, su menú y la documentación OpenAPI. `tests/Api/CareerApiTest.php`
hace lo propio con planes de estudio y el árbol de materias por año.
`tests/Api/SubjectApiTest.php` cubre materias, sus planes y el menú.
`tests/Api/UserApiTest.php` cubre usuarios, el 403 para no administradores y el
menú. `tests/Api/ClassroomApiTest.php` cubre aulas, sus recursos y el acceso de
un usuario común. `tests/Controller/SpaTest.php`
verifica que la vista legacy siga siendo el default. Corren con PHPUnit 11 sobre
una base separada (`kimkelen_modern_test`).

Preparación inicial (una vez):

```powershell
# Copiá tu DSN real a un archivo ignorado por git:
# .env.test.local -> DATABASE_URL="mysql://root:root@127.0.0.1:3306/kimkelen_modern?..."
php bin\console doctrine:database:create --env=test
php bin\console doctrine:migrations:migrate --env=test --no-interaction
php bin\console app:load-fixtures --env=test --force --no-debug
php bin\console app:seed-analytic-demo --env=test
```

Después, cada vez que quieras verificar:

```powershell
php bin\phpunit --testdox
```

> `config/packages/doctrine.yaml` agrega `_test` al nombre de la BD cuando
> `APP_ENV=test`, así que los tests nunca escriben sobre `kimkelen_modern`.

Próximo paso de esta capa: seguir con los catálogos con datos (obras sociales,
tipos de falta, tipos de sanción) y luego cursos y divisiones, reutilizando la
misma API y las pantallas de la SPA.
