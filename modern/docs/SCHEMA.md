# Esquema: de Propel 1.3 a Doctrine ORM 3

El modelo de datos se generó desde los 7 archivos YAML de Propel del legacy:

| Archivo | Descripción |
|---|---|
| `config/schema.yml` | Modelo principal (materias, carreras, alumnos) |
| `config/person-schema.yml` | Personas, direcciones, documentación |
| `config/reference-schema.yml` | Catálogos de referencia |
| `config/course-schema.yml` | Cursos, calificaciones, exámenes, libros |
| `config/attendance-day-schema.yml` | Asistencia, inasistencias, licencias |
| `config/pathway-schema.yml` | Trayectos educativos |
| `config/analytics-schema.yml` | Analíticos y certificados |

## Resultado

- **103 entidades** en `src/Entity/` (102 del legacy + 1 stub de `sf_guard_user`).
- **154 relaciones** `ManyToOne` con `onDelete` propagado (`CASCADE`, `RESTRICT`, `SET NULL`).
- **103 tablas / 154 foreign keys** en la migración `migrations/Version20261130000000.php`.
- SQL equivalente para importar desde phpMyAdmin: `migrations/baseline.sql`.

## Regeneración

```powershell
cd modern
php tools/generate_entities.php
php bin/console doctrine:schema:create --dump-sql > migrations\baseline.sql
php tools/make_migration.php
php bin/console doctrine:schema:validate --skip-sync
```

Los scripts toleran dos particularidades del YAML original que Symfony/Yaml rechaza:

1. Claves `onDelete` duplicadas dentro de una misma columna (se conserva la primera).
2. Nombres de clase con espacio antes de los dos puntos, p. ej. `ObservationMark :`.

## Decisiones y limitaciones

- **`id` implícito**: 7 clases no declaraban clave primaria (`AbsenceType`, `JustificationType`, `StudentAttendance`, etc.). Propel agregaba un `id` automáticamente; el generador hace lo mismo.
- **Nombres de tabla por defecto**: se convierten a `snake_case` (`ExaminationSubject` → `examination_subject`). La clave `tablename` en minúsculas de `sfGuardUserProfile` también se respeta.
- **`sf_guard_user`**: es una tabla del plugin sfGuard, no está en los YAML. Se agregó una entidad mínima de compatibilidad (`SfGuardUser`, solo `id` y `username`) para mantener las 2 claves foráneas que la referencian. La autenticación se rediseñará con el componente Security de Symfony.
- **Claves compuestas**: 12 columnas tienen `primaryKey: true` (algunas con una coma final, p. ej. `true,`) en clases que también tienen `id` propio. Se mantuvieron como columnas normales para no bloquear la generación; si se necesita fidelidad exacta, hay que revisarlas manualmente.
- **Tipos**: `varchar(n)` → `string(n)`, `longvarchar` → `text`, `decimal(size,scale)` → `decimal`, `float` → `float`, `date`/`time` → `*_immutable`, `blob` → `blob`, `created_at`/`updated_at` → `datetime_immutable`.
- **Sin datos**: no hay dump de producción. La migración crea solo la estructura. Los catálogos se cargarán después desde `data/fixtures/` del legacy.
