# Leasein · Equipos (Reto técnico, Parte 1)

Aplicación fullstack para **filtrar códigos de equipos pegados desde Excel y verificar cuáles existen** en la base de datos.

- **Backend:** API REST en Laravel 13 con PostgreSQL.
- **Frontend:** Vue 3 con PrimeVue DataTable.

| | |
|---|---|
| **Demo desplegada** | https://leasein-equipos.onrender.com (plan gratuito: la primera carga tras un rato sin visitas puede tardar cerca de un minuto) |
| **Código** | https://github.com/BJRM03/leasein-equipos |

## Funcionalidades

- **Tabla de equipos** (PrimeVue DataTable) con las columnas Código, Cliente, Tipo, Estado y Fecha de Entrega. Incluye ordenamiento y paginación.
- **Filtro por subcadena en cada columna.** Escribir `EQ` encuentra `EQ001`, `EQ-A12`, etc. No distingue mayúsculas y la fecha se filtra tal como se ve (`dd/mm/aaaa`).
- **Textarea para pegar códigos** desde Excel, uno por línea. Se quitan espacios, líneas vacías y repetidos.
- **Botón "Filtrar por códigos pegados".** La tabla muestra solo los equipos cuyo código contiene alguno de los códigos pegados, y se puede combinar con los filtros de columna.
- **Alerta visual con los códigos no encontrados.** Viene de la API `POST /api/validar-equipos` e incluye un botón para copiarlos.
- **Validación en el frontend y en el backend**, con los mismos límites y mensajes en español.
- **Identidad visual de Leasein:** negro, blanco y naranja `#FF5500` como acento, con Montserrat como en [leasein.pe](https://leasein.pe). Un resumen arriba muestra cuántos equipos hay en cada estado.

## Tecnologías

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.4, Laravel 13, PostgreSQL 17 |
| Frontend | Vue 3 (Composition API + TypeScript), PrimeVue 4 (tema Aura con los colores de Leasein), Tailwind CSS 4, Vite 8 |
| Pruebas | PHPUnit (API), Vitest (lógica del frontend), vue-tsc (tipos) |
| Calidad | Laravel Pint, GitHub Actions (CI con PostgreSQL real) |
| Infraestructura | Docker (Nginx + PHP-FPM), Docker Compose, Render + Neon (despliegue) |

## Cómo levantar el proyecto

### Opción 1: con Docker (recomendada)

Requisitos: [Docker Desktop](https://www.docker.com/products/docker-desktop/), o Docker Engine con Compose.

```bash
git clone https://github.com/BJRM03/leasein-equipos.git
cd leasein-equipos
docker compose up -d --build
```

Abre **http://localhost:8080**.

- Al arrancar, el contenedor ejecuta las migraciones y carga **43 equipos de ejemplo** de forma automática.
- La primera vez tarda unos minutos, porque descarga las imágenes y las dependencias.

| Acción | Comando |
|---|---|
| Ver los logs | `docker compose logs -f app` |
| Detener (los datos se conservan en un volumen) | `docker compose down` |
| Detener y borrar los datos | `docker compose down -v` |

La imagen es la misma que se usa en producción, así que no trae las dependencias de desarrollo. Para correr los tests usa la opción manual; también los ejecuta el CI.

PostgreSQL queda expuesto en `localhost:5432` (base `leasein_equipos`, usuario `leasein`, contraseña `leasein`, solo para desarrollo local).

### Opción 2: manual

Requisitos:

- PHP 8.4 con la extensión `pdo_pgsql`
- Composer 2
- Node.js 24
- PostgreSQL 17. Si no lo tienes instalado, puedes levantar solo la base de datos con `docker compose up -d db`.

```bash
git clone https://github.com/BJRM03/leasein-equipos.git
cd leasein-equipos

composer install
cp .env.example .env          # ya apunta a PostgreSQL en 127.0.0.1:5432
php artisan key:generate
php artisan migrate --seed    # crea las tablas y carga los equipos de ejemplo

npm install
npm run build                 # o "npm run dev" para desarrollo con recarga en caliente

php artisan serve
```

Abre **http://localhost:8000**.

Si tu PostgreSQL usa otro usuario o base de datos, ajusta las variables `DB_*` del archivo `.env`.

## API

Todas las rutas responden JSON, también los errores de validación (código `422`).

### `GET /api/equipos`

Devuelve todos los equipos, ordenados por código.

```json
{
  "data": [
    {
      "id": 1,
      "codigo": "EQ001",
      "tipo": "Laptop",
      "cliente": "Agroexport Norte SAC",
      "estado": "alquilado",
      "estado_label": "Alquilado",
      "fecha_entrega": "2025-06-14"
    }
  ]
}
```

### `POST /api/validar-equipos`

Recibe los códigos y devuelve cuáles existen y cuáles no.

```bash
curl -X POST http://localhost:8080/api/validar-equipos \
  -H "Content-Type: application/json" \
  -d '{ "codigos": ["EQ001", "EQ002", "EQ999"] }'
```

```json
{
  "encontrados": ["EQ001", "EQ002"],
  "no_encontrados": ["EQ999"]
}
```

**Reglas:**

- **Coincidencia.** Un código está "encontrado" si aparece **dentro** del código de algún equipo (subcadena, sin distinguir mayúsculas). Es la misma regla que usa la tabla. Ver [decisiones](#decisiones-técnicas).
- **Validación.** `codigos` debe ser una lista de 1 a 500 códigos. Cada código es texto de hasta 50 caracteres y no puede estar vacío. Se ignoran los espacios al inicio y al final.
- **Repetidos.** Los códigos repetidos se cuentan una sola vez.
- **Límite de uso.** Se aceptan 60 solicitudes por minuto.

Ejemplo de error:

```json
{
  "message": "El código de la posición 2 está vacío.",
  "errors": { "codigos.1": ["El código de la posición 2 está vacío."] }
}
```

## Decisiones técnicas

- **La API también busca por subcadena.** El enunciado pide que la tabla filtre por subcadena. Si la API buscara el código exacto, al pegar `EQ00` la tabla mostraría `EQ001` y `EQ002`, pero la alerta diría que `EQ00` no existe. Con la misma regla en los dos lados, la alerta nunca contradice lo que se ve.
- **Una sola consulta para validar.** `ValidarCodigosEquipos` trae en una consulta solo los equipos que contienen alguno de los códigos pegados y luego clasifica cada código en PHP. Los comodines de `LIKE` (`%` y `_`) se escapan para buscarlos como texto literal.
- **La tabla filtra en el navegador.** `GET /api/equipos` devuelve todos los registros, como pide el enunciado, y la tabla se filtra al instante con los filtros de PrimeVue.
  - Si los equipos fueran decenas de miles, conviene paginar y filtrar en el servidor, y agregar un índice trigram (`pg_trgm`) para que las búsquedas por subcadena sean rápidas.
- **Validación en dos capas.**
  - El frontend valida antes de enviar, para dar una respuesta inmediata.
  - El backend (`ValidarEquiposRequest`) vuelve a validar, porque la API se puede llamar sin la interfaz.
  - Los límites son los mismos en las dos capas y el frontend muestra los mensajes del backend si algo falla.
- **Respuestas en desorden.** Si se pulsa "Filtrar" varias veces seguidas, solo se muestra la respuesta de la última solicitud.
- **Estado del equipo como enum** (`disponible`, `alquilado`, `mantenimiento`, `de_baja`). Solo los equipos alquilados tienen cliente y fecha de entrega.
- **Seeder con datos fijos.** Los datos de ejemplo no son aleatorios, así que los ejemplos de este README siempre funcionan igual. El seeder se puede ejecutar varias veces sin duplicar datos (upsert por código).

## Estructura

```
app/
├── Actions/ValidarCodigosEquipos.php       # lógica de encontrados / no encontrados
├── Enums/EstadoEquipo.php
├── Http/
│   ├── Controllers/Api/                    # EquipoController, ValidarEquiposController
│   ├── Requests/ValidarEquiposRequest.php  # validación de la API
│   └── Resources/EquipoResource.php        # formato JSON de un equipo
└── Models/Equipo.php
database/
├── migrations/…_create_equipos_table.php
├── factories/EquipoFactory.php
└── seeders/EquipoSeeder.php
resources/js/
├── App.vue                                 # pantalla principal
├── api/equipos.ts                          # cliente de la API
├── components/                             # TablaEquipos, FiltroCodigosPegados, AlertaValidacion
├── composables/                            # useEquipos, useFiltroCodigos
├── types/equipo.ts
└── utils/codigos.ts (+ codigos.test.ts)    # parseo, validación y coincidencia
routes/api.php                              # rutas de la API
tests/Feature/                              # tests de la API y de la página
```

## Pruebas

```bash
php artisan test     # 19 tests de la API (listado, validación, errores, seeder)
npm test             # 12 tests de la lógica del frontend (Vitest)
npm run types        # revisión de tipos con vue-tsc
vendor/bin/pint      # estilo de código PHP
```

GitHub Actions ejecuta todo lo anterior en cada push y pull request, con los tests de la API corriendo contra **PostgreSQL 17 real**.

## Despliegue

La aplicación se despliega en **Render** con el mismo `Dockerfile` y la base de datos en **Neon**, un PostgreSQL administrado.

1. **Crear la base de datos.** En Neon, crea un proyecto PostgreSQL en la misma región que el servicio de Render (la demo usa N. Virginia). Copia su cadena de conexión directa, con **Connection pooling** desactivado (`postgresql://…?sslmode=require`).
2. **Crear el servicio en Render.** Ve a **New → Blueprint**, elige este repositorio y Render leerá [`render.yaml`](render.yaml). Completa dos variables:
   - `DB_URL`: la cadena de conexión de Neon.
   - `APP_KEY`: una clave nueva. Puede generarse con `php artisan key:generate --show` o con el botón **Generate** de Render, que crea una cadena de 32 caracteres que Laravel también acepta.
3. **Desplegar.** Render construye la imagen y la app arranca. Al iniciar, ejecuta las migraciones y carga los datos de ejemplo.

**Configuración de producción:** `APP_DEBUG=false`, sesiones en cookie y caché en archivos, para no escribir en la base de datos en cada visita. Además, `trustProxies` hace que Laravel genere URLs `https` detrás del proxy de Render.

> En el plan gratuito de Render, el servicio se apaga tras unos minutos sin visitas. La primera carga después de eso puede tardar alrededor de un minuto.

## Flujo de trabajo con Git

- **`main`:** versión estable y desplegada.
- **`develop`:** rama de integración.
- **Cada cambio en su rama**, por ejemplo `feature/equipos-api`, `feature/docker-postgres`, `feature/frontend-vue`, `ci/github-actions` o `docs/readme`. Entra a `develop` mediante un **pull request** ([ver PRs](https://github.com/BJRM03/leasein-equipos/pulls?q=is%3Apr)).
- **Commits** con el formato [Conventional Commits](https://www.conventionalcommits.org/es/v1.0.0/): `feat`, `fix`, `test`, `build`, `ci`, `docs`.
- **Versiones** con [Versionado Semántico](https://semver.org/lang/es/). Cada versión sale de una rama `release/vX.Y.Z` que entra a `main` por pull request. Luego se crea el tag `vX.Y.Z` con su [GitHub Release](https://github.com/BJRM03/leasein-equipos/releases), y la misma rama vuelve a `develop`. Los cambios de cada versión están en el [CHANGELOG](CHANGELOG.md).
