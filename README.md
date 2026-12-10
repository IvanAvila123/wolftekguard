<div align="center">

<img src="public/logo.svg" alt="WolftekGuard" width="72" />

# WolftekGuard

**Sistema web para capturar, validar y dar seguimiento a ventas empresariales de telefonía móvil.**

Lo usa el equipo de capturistas en su trabajo diario: registra cada venta con sus líneas y equipos, genera los archivos que pide el operador y guarda el expediente del cliente.

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![React](https://img.shields.io/badge/React-19-61DAFB?logo=react&logoColor=black)
![Inertia](https://img.shields.io/badge/Inertia.js-2-9553E9)
![TypeScript](https://img.shields.io/badge/TypeScript-5-3178C6?logo=typescript&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Tests](https://img.shields.io/badge/tests-167_passing-2EA043)

<img src="docs/capturas/dashboard.png" alt="Dashboard de WolftekGuard" width="100%" />

</div>

> Todas las capturas de este documento usan datos ficticios generados para la demostración.

---

## Contenido

- [El problema](#el-problema)
- [Funcionalidades](#funcionalidades)
- [Capturas](#capturas)
- [Arquitectura](#arquitectura)
- [Stack](#stack)
- [Instalación local](#instalación-local)
- [Configuración](#configuración)
- [Pruebas y calidad](#pruebas-y-calidad)
- [Despliegue](#despliegue)
- [Comandos de operación](#comandos-de-operación)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Seguridad](#seguridad)

---

## El problema

Antes de WolftekGuard, cada venta se capturaba a mano en hojas de cálculo. El texto **MATCH** y los **CSV por BOT** que pide el operador se armaban uno por uno, y los documentos del cliente quedaban repartidos entre correos y carpetas. Eso traía errores de captura, DN vendidos dos veces y expedientes incompletos.

WolftekGuard junta todo ese flujo en una sola aplicación: guía la captura, valida los datos antes de guardar, genera los archivos al instante y deja a cada venta con su estatus, historial y expediente.

## Funcionalidades

### Captura de ventas
- **Asistente en 4 pasos** (Cliente → Líneas → Condiciones → Revisión) con barra de progreso y checklist de lo que falta.
- **Autocompletado de clientes conocidos** por razón social, cuenta o ID CTE.
- **BOTs con costo y sin costo**: cada BOT agrupa sus DN, equipo, plan, plazo, DMR, protección y redes.
- **Captura rápida de DN**: se escriben o se pega una lista completa, y el sistema los separa y valida.
- **Equipo desde el inventario** con piezas disponibles, sugerencias de equipos usados en ventas anteriores, o escrito a mano si no existe.
- **Borradores automáticos**: la captura se guarda mientras se escribe y se puede retomar después.

### Validaciones de negocio
- **DN duplicados** dentro de la misma venta.
- **DN ocupados en otra venta abierta**: impide vender la misma línea dos veces, incluso entre usuarios, sin revelar el cliente ajeno.
- **SKU contra inventario** y descuento de stock al guardar, con registro de cada movimiento.
- **Control de versiones por venta**: si dos personas editan la misma venta, se muestra una comparación campo por campo para resolver el conflicto en lugar de sobrescribir.

### Archivos para el operador
- **MATCH** generado automáticamente: se copia o se descarga como `.txt`.
- **CSV por BOT**, más un CSV con todas las líneas con costo y otro con las sin costo, en el formato exacto que lee el sistema del operador.

### Seguimiento
- **Estatus**: En Proceso, Captura, Reingreso, Líneas Atrapadas, No Avanzó a Crédito, Rechazada, Cancelada y Terminado.
- **Dashboard mensual** con indicadores y una lista de ventas que **requieren atención**, cada una con su siguiente paso.
- **Filtros** por mes, estatus, prioridad y expediente incompleto, con búsqueda por cliente, tipo, cuenta o ID CTE.
- **Notas e historial** de cada venta: quién cambió qué y cuándo.
- **Archivado y restauración** de ventas (soft delete).

### Expediente digital
- Documentos obligatorios (INE, CURP, formato SAE, modelo financiero, OC, OP) más archivos adicionales.
- Ver, **descargar**, reemplazar o quitar cada archivo. Se guardan en un disco privado y solo se sirven al dueño de la venta.

### Inventario y machotes
- **Importación desde Excel** con vista previa, plantilla descargable y columnas de almacén dinámicas.
- Inventario **compartido** entre usuarios que se actualiza solo cada 2 minutos.
- **Machotes**: plantillas de mensajes con variables (`{CLIENTE}`, `{CUENTA}`, `{DN}`…) que se llenan con los datos de la venta.

### Pensado para el trabajo real
- **Funciona sin conexión** gracias a un service worker y una cola de cambios pendientes. Al volver el internet sincroniza solo, y lo que falle se puede reintentar o resolver.
- **Diseño responsivo** con navegación inferior en celular.
- **Cuentas por usuario**: cada capturista ve solo sus ventas.

## Capturas

<table>
  <tr>
    <td width="50%"><img src="docs/capturas/login.png" alt="Inicio de sesión" /><p align="center"><sub>Inicio de sesión</sub></p></td>
    <td width="50%"><img src="docs/capturas/ventas.png" alt="Lista de ventas" /><p align="center"><sub>Lista de ventas con filtros por estatus</sub></p></td>
  </tr>
  <tr>
    <td><img src="docs/capturas/captura.png" alt="Captura de venta, paso Cliente" /><p align="center"><sub>Captura guiada: datos del cliente y progreso</sub></p></td>
    <td><img src="docs/capturas/captura-lineas.png" alt="Captura de venta, paso Líneas" /><p align="center"><sub>BOTs, DN y equipo conectado al inventario</sub></p></td>
  </tr>
  <tr>
    <td><img src="docs/capturas/venta-creada.png" alt="Venta creada" /><p align="center"><sub>MATCH y CSV por BOT listos al guardar</sub></p></td>
    <td><img src="docs/capturas/detalle.png" alt="Detalle de venta" /><p align="center"><sub>Detalle: estatus, archivos y expediente</sub></p></td>
  </tr>
  <tr>
    <td><img src="docs/capturas/inventario.png" alt="Inventario" /><p align="center"><sub>Inventario importado desde Excel</sub></p></td>
    <td><img src="docs/capturas/machotes.png" alt="Machotes" /><p align="center"><sub>Machotes con variables</sub></p></td>
  </tr>
</table>

<p align="center">
  <img src="docs/capturas/movil-dashboard.png" alt="Dashboard en celular" width="260" />
  &nbsp;&nbsp;
  <img src="docs/capturas/movil-detalle.png" alt="Detalle de venta en celular" width="260" />
  <br /><sub>Versión móvil</sub>
</p>

## Arquitectura

Es un monolito **Laravel + Inertia + React**: el servidor resuelve rutas, autorización y validación, y entrega a React los datos ya listos como *props*, sin una API REST aparte.

```mermaid
flowchart LR
    subgraph Navegador
        UI[React 19 + TypeScript]
        SW[Service worker<br/>caché de la app]
        OB[Outbox<br/>cambios pendientes]
    end
    subgraph Servidor["Laravel 13"]
        R[Rutas + Policies]
        FR[Form Requests<br/>validación de negocio]
        C[Controladores]
        M[Eloquent]
    end
    DB[(MySQL / SQLite)]
    FS[(Disco privado<br/>expedientes)]

    UI -- Inertia --> R --> FR --> C --> M --> DB
    C --> FS
    UI <--> SW
    UI --> OB -- reintento al reconectar --> R
```

Decisiones principales:

| Decisión | Por qué |
| --- | --- |
| **Inertia en lugar de una API** | Un solo código de rutas, validación y autorización, sin duplicar lógica en el cliente. |
| **Validación en Form Requests** | Las reglas de negocio (DN ocupados, SKU válidos, documentos permitidos) viven en un solo lugar y tienen pruebas. |
| **Policies por venta** | Cada ruta de venta y de expediente pasa por `VentaPolicy`: un usuario nunca abre, edita ni descarga lo de otro. |
| **Versión optimista** | Cada venta tiene una columna `version`; una edición sobre datos viejos se detecta y se resuelve con una comparación de tres vías. |
| **Offline primero en la captura** | Borradores locales, service worker y una cola de cambios. La captura no se detiene si se cae el internet. |
| **Archivos en disco privado** | Los expedientes no son públicos: se sirven por un controlador autorizado. |

### Modelo de datos

```mermaid
erDiagram
    USER ||--o{ VENTA : captura
    VENTA ||--|{ VENTA_BOT : tiene
    VENTA_BOT ||--|{ VENTA_LINEA : "DN"
    VENTA ||--o{ VENTA_DOCUMENTO : expediente
    VENTA ||--o{ VENTA_NOTA : notas
    VENTA ||--o{ VENTA_EVENTO : historial
    INVENTARIO_ITEM ||--o{ INVENTARIO_STOCK : "por almacén"
    INVENTARIO_ITEM ||--o{ INVENTARIO_MOVIMIENTO : movimientos
    INVENTARIO_IMPORTACION ||--o{ INVENTARIO_ITEM : actualiza
    MACHOTE
```

## Stack

| Capa | Tecnología |
| --- | --- |
| Backend | PHP 8.5, Laravel 13, Inertia Laravel 2, Ziggy, PhpSpreadsheet, Socialite |
| Frontend | React 19, TypeScript 5, Inertia React 2, Tailwind CSS 4, Radix UI, Phosphor Icons |
| Build | Vite 6 |
| Base de datos | MySQL en producción · SQLite en desarrollo y pruebas |
| Pruebas | Pest 4 |
| Calidad | Laravel Pint, ESLint, Prettier, TypeScript estricto |

## Instalación local

**Requisitos:** PHP 8.5, Composer 2, Node.js 20+ y npm.

```bash
git clone https://github.com/IvanAvila123/wolftekguard.git
cd wolftekguard

composer install
npm install

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

composer run dev
```

`composer run dev` levanta en paralelo el servidor, la cola, los logs (Pail) y Vite. La app queda en `http://localhost:8000`.

El seeder crea un usuario de prueba (`test@example.com` / `password`), inventario, machotes y ventas de ejemplo.

## Configuración

Variables propias del proyecto, además de las estándar de Laravel (`APP_*`, `DB_*`, `MAIL_*`):

| Variable | Default | Descripción |
| --- | --- | --- |
| `APP_TIMEZONE` | `America/Mexico_City` | Zona horaria de fechas y respaldos. |
| `WOLFTEK_REGISTRO_ABIERTO` | `false` | Si es `false`, nadie puede registrarse solo; los usuarios se crean por consola. |
| `WOLFTEK_LIMITE_POR_MINUTO` | `240` | Peticiones por minuto por usuario. |
| `WOLFTEK_RESPALDOS_CARPETA` | `storage/app/respaldos` | Dónde se guardan los `.zip` de respaldo. |
| `WOLFTEK_RESPALDOS_DIAS` | `14` | Días que se conservan los respaldos. |
| `WOLFTEK_RESPALDOS_HORA` | `02:30` | Hora del respaldo diario. |
| `WOLFTEK_RESPALDOS_METODO` | `auto` | `mysqldump`, `php` o `auto` (PHP puro en hosting compartido). |
| `GOOGLE_*`, `MICROSOFT_*`, `FACEBOOK_*` | vacío | Inicio de sesión social opcional. Si se deja vacío, el botón aparece deshabilitado. |

## Pruebas y calidad

```bash
php artisan test --compact     # suite completa (Pest)
vendor/bin/pint                # estilo PHP
npm run lint                   # ESLint
npm run format:check           # Prettier
npx tsc --noEmit               # tipos de TypeScript
```

La suite tiene **167 pruebas** y cubre:

- Captura, edición, archivado y restauración de ventas.
- Validación de DN duplicados u ocupados, SKU e inventario.
- Cambios de estatus y sus reglas (por ejemplo, no reabrir una venta si su DN ya está en otra abierta).
- Expediente: subida, reemplazo, tipos de archivo permitidos, vista y descarga.
- **Aislamiento entre usuarios**: 403 al abrir, editar o descargar lo de otro.
- Importación de inventario desde Excel.
- Respaldos, cabeceras de seguridad, límite de peticiones y página de error en español.

## Despliegue

Producción corre en **Hostinger (hosting compartido)** con MySQL y se despliega automáticamente con cada push a `main`.

- `public/build` **se versiona en el repositorio** porque el hosting no ejecuta `npm`. Antes de cada push se corre `npm run build`.
- Tras cambios en migraciones, rutas o `.env`, se ejecuta en el servidor:

  ```bash
  php artisan migrate --force && php artisan optimize
  ```

- En un servidor con Node disponible, `composer desplegar` hace todo el ciclo: dependencias, build, modo mantenimiento, migraciones y cachés.
- El respaldo diario necesita el cron del scheduler:

  ```cron
  * * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1
  ```

## Comandos de operación

| Comando | Qué hace |
| --- | --- |
| `php artisan wolftek:crear-usuario {email} "{nombre}"` | Crea un usuario. El registro público está cerrado. |
| `php artisan wolftek:respaldo` | Respalda la base de datos y los expedientes en un `.zip` y borra los respaldos viejos. Corre a diario. |

## Estructura del proyecto

```
app/
├── Console/Commands/        # wolftek:crear-usuario, wolftek:respaldo
├── Http/
│   ├── Controllers/         # Ventas, estatus, notas, expediente, inventario, machotes
│   ├── Middleware/          # Cabeceras de seguridad, Inertia
│   └── Requests/            # Validación de negocio (VentaRequest, documentos…)
├── Models/                  # Venta, VentaBot, VentaLinea, VentaDocumento, Inventario…
└── Policies/                # VentaPolicy: cada venta solo para su dueño
resources/js/
├── components/nocturne/     # Sistema de diseño propio (botones, tablas, drawers…)
├── pages/                   # Páginas de Inertia
└── wolftek/
    ├── screens/             # Dashboard, ventas, captura, inventario, machotes
    ├── offline/             # Outbox y estado de conexión
    ├── conflict.ts          # Resolución de conflictos de edición
    └── use-wolftek.ts       # Estado y lógica de la app
public/sw.js                 # Service worker (modo sin conexión)
tests/Feature/               # Pruebas con Pest
```

## Seguridad

- Autorización por **policy** en cada ruta de venta y expediente.
- Expedientes en **disco privado**, servidos solo por un controlador autorizado. Se rechazan archivos ejecutables o peligrosos.
- **Cabeceras de seguridad** (`X-Frame-Options`, `nosniff`, `Referrer-Policy`, `Permissions-Policy` y HSTS en HTTPS) y **límite de peticiones** por usuario.
- Registro público **cerrado** por defecto.
- Respaldos diarios automáticos. Como dejan los `.zip` en el mismo servidor, conviene copiarlos fuera periódicamente.

---

<div align="center">
<sub>Desarrollado por <b>Jesus Ivan Avila</b> · Uso interno</sub>
</div>
