# Changelog

Todos los cambios importantes del proyecto se registran en este archivo.

El formato sigue [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/) y el proyecto usa [Versionado Semántico](https://semver.org/lang/es/).

## [1.0.0] - 2026-12-15

Primera versión estable, la que se entrega para el reto técnico.

### Cambiado

- Identidad visual de Leasein en toda la vista ([#14](https://github.com/BJRM03/leasein-equipos/pull/14)):
  - Montserrat como tipografía y un tema de PrimeVue en negro, grises y el naranja `#FF5500` de la marca.
  - Barra superior con la marca y un resumen del inventario por estado.
  - Estados con un punto de color en lugar de etiquetas pastel.
- La pestaña del navegador muestra "Equipos en alquiler · Leasein (reto técnico, Parte 1)". ([#14](https://github.com/BJRM03/leasein-equipos/pull/14))

## [0.1.1] - 2026-12-15

### Agregado

- Enlace de la demo desplegada en Render, con el aviso de arranque en frío del plan gratuito. ([#10](https://github.com/BJRM03/leasein-equipos/pull/10))

### Corregido

- La pestaña del navegador en producción mostraba "Laravel": el Blueprint de Render ahora define `APP_NAME` y `APP_LOCALE`. ([#11](https://github.com/BJRM03/leasein-equipos/pull/11))

### Documentación

- Pasos de despliegue más precisos: conexión directa de Neon (sin pooling) y el botón Generate de Render para `APP_KEY`. ([#10](https://github.com/BJRM03/leasein-equipos/pull/10))

## [0.1.0] - 2026-12-15

### Agregado

- Tabla `equipos` (codigo, tipo, cliente, estado, fecha_entrega) con modelo, factory y un seeder de 43 equipos de ejemplo que se puede ejecutar varias veces. ([#1](https://github.com/BJRM03/leasein-equipos/pull/1))
- `GET /api/equipos`: lista todos los equipos ordenados por código. ([#1](https://github.com/BJRM03/leasein-equipos/pull/1))
- `POST /api/validar-equipos`: separa los códigos en encontrados y no encontrados. ([#1](https://github.com/BJRM03/leasein-equipos/pull/1))
  - Busca por subcadena sin distinguir mayúsculas, en una sola consulta.
  - Valida 1 a 500 códigos de hasta 50 caracteres, con mensajes en español.
- Docker Compose con la app (PHP 8.4, Nginx) y PostgreSQL 17. Al arrancar se ejecutan las migraciones y el seeder. ([#2](https://github.com/BJRM03/leasein-equipos/pull/2))
- Frontend en Vue 3 + PrimeVue DataTable. ([#3](https://github.com/BJRM03/leasein-equipos/pull/3))
  - Filtro por subcadena en cada columna.
  - Textarea para pegar códigos desde Excel y botón "Filtrar por códigos pegados".
  - Alerta con los códigos no encontrados que devuelve la API.
- CI con GitHub Actions: Pint y PHPUnit contra PostgreSQL 17, más vue-tsc, Vitest y el build de Vite. ([#4](https://github.com/BJRM03/leasein-equipos/pull/4))
- README con instalación, API, decisiones técnicas y flujo de Git. ([#5](https://github.com/BJRM03/leasein-equipos/pull/5))
- Configuración de despliegue en Render (Blueprint) con PostgreSQL en Neon. ([#6](https://github.com/BJRM03/leasein-equipos/pull/6))

[1.0.0]: https://github.com/BJRM03/leasein-equipos/releases/tag/v1.0.0
[0.1.1]: https://github.com/BJRM03/leasein-equipos/releases/tag/v0.1.1
[0.1.0]: https://github.com/BJRM03/leasein-equipos/releases/tag/v0.1.0
