# ProviderG

Aplicación web para controlar los **planes de compra anuales** de las Unidades Organizativas. Cada unidad reporta los productos que necesitará para el próximo ejercicio fiscal, seleccionándolos de un catálogo común. La Unidad de Compras Públicas consolida esa información para planificar las compras del año.

Es una aplicación de uso interno y cerrada: no existe registro público. Las cuentas las crea un administrador.

EL DOCUMENTO SE ENCUENTRA EN ESTE PROYECTO DENTRO DE docs/Evalucion-Kevin-Arevalo.pdf

## Contenido

- [ProviderG](#providerg)
  - [Contenido](#contenido)
  - [Funcionalidades](#funcionalidades)
  - [Stack técnico](#stack-técnico)
    - [Paquetes principales](#paquetes-principales)
  - [Requisitos](#requisitos)
  - [Instalación local](#instalación-local)
    - [Notas para desarrollo](#notas-para-desarrollo)
  - [Usuarios de prueba](#usuarios-de-prueba)
  - [Despliegue en producción](#despliegue-en-producción)
    - [Actualizar una instalación existente](#actualizar-una-instalación-existente)
  - [Roles y permisos](#roles-y-permisos)
  - [Guía de módulos](#guía-de-módulos)
    - [Inicio](#inicio)
    - [Planes de compra](#planes-de-compra)
    - [Reportes](#reportes)
    - [Productos](#productos)
    - [Unidades organizativas](#unidades-organizativas)
    - [Usuarios](#usuarios)
    - [Roles](#roles)
    - [Permisos](#permisos)
    - [Ajustes de la cuenta](#ajustes-de-la-cuenta)
  - [Reglas de negocio](#reglas-de-negocio)
  - [Desarrollo y calidad de código](#desarrollo-y-calidad-de-código)
  - [Respaldo de la base de datos](#respaldo-de-la-base-de-datos)

## Funcionalidades

- Catálogo de productos con unidad de medida, precio de referencia e imagen.
- Catálogo de unidades organizativas.
- Planes de compra por unidad y año fiscal, con el flujo **borrador, enviado y entregado**.
- Cálculo del costo total por producto, por plan y por año fiscal.
- Reporte en PDF con vista previa antes de descargar.
- Administración de usuarios, roles y permisos desde la interfaz.
- Auditoría de cambios en los modelos de negocio y en los usuarios.
- Menú y acciones visibles según los permisos de cada usuario.
- Interfaz en español, adaptable a escritorio y móvil, con modo claro y oscuro.

## Stack técnico

Versiones instaladas en el proyecto:

| Capa                    | Tecnología                                     | Versión      |
| ----------------------- | ---------------------------------------------- | ------------ |
| Lenguaje backend        | PHP                                            | 8.5          |
| Framework               | Laravel                                        | 13.45        |
| Base de datos           | MySQL                                          | 8.0          |
| Puente backend/frontend | Inertia.js (inertia-laravel / @inertiajs/vue3) | 3.8 / 3.11   |
| Framework frontend      | Vue                                            | 3.5          |
| Lenguaje frontend       | TypeScript                                     | 5.9          |
| Estilos                 | Tailwind CSS                                   | 4.3          |
| Componentes UI          | shadcn-vue (sobre Reka UI)                     | Reka UI 2.12 |
| Íconos                  | Lucide                                         | 1.17         |
| Empaquetador            | Vite+ (vite-plus)                              | 1.8          |
| Rutas tipadas           | Laravel Wayfinder                              | 0.1.23       |
| Autenticación           | Laravel Fortify                                | 1.44         |
| Node.js (desarrollo)    | Node / npm                                     | 26 / 11      |

### Paquetes principales

| Paquete                       | Versión | Uso en el proyecto                                                                    |
| ----------------------------- | ------- | ------------------------------------------------------------------------------------- |
| `spatie/laravel-permission`   | 8.5     | Roles y permisos. Cada módulo se protege por permiso, no por rol.                     |
| `spatie/laravel-activitylog`  | 5.1     | Auditoría de cambios en unidades, productos, planes, líneas de plan y usuarios.       |
| `spatie/laravel-medialibrary` | 11.23   | Imagen del producto y su miniatura. Solo se usa en el módulo de productos.            |
| `barryvdh/laravel-dompdf`     | 3.1     | Generación del reporte en PDF (PHP puro, sin binarios externos).                      |
| `laravel/fortify`             | 1.44    | Inicio de sesión, recuperación de contraseña, verificación de correo, 2FA y passkeys. |
| `laravel/wayfinder`           | 0.1     | Genera funciones TypeScript para las rutas y controladores de Laravel.                |
| `pestphp/pest`                | 5.3     | Pruebas automatizadas.                                                                |
| `larastan/larastan`           | 3.16    | Análisis estático de PHP.                                                             |
| `laravel/pint`                | 1.32    | Formato del código PHP.                                                               |

## Requisitos

- PHP 8.3 o superior con las extensiones `pdo_mysql`, `mbstring`, `dom`, `fileinfo` y `gd`.
- Composer 2.
- Node.js 22 o superior y npm.
- MySQL 8.0 o superior.

> **Formatos de imagen.** Los formatos que acepta el sistema dependen de la extensión `gd` instalada. El sistema lo detecta solo y el selector de archivos muestra únicamente los formatos compatibles. Algunas distribuciones de PHP, como Herd Lite, traen `gd` sin soporte JPEG ni WebP; en ese caso solo se aceptan PNG y GIF. Para aceptar JPG, instala un PHP con `gd` compilado con soporte JPEG.

## Instalación local

1. Clona el repositorio y entra en la carpeta del proyecto:

    ```bash
    git clone <url-del-repositorio> provider-g
    cd provider-g
    ```

2. Instala las dependencias de PHP y de Node:

    ```bash
    composer install
    npm install
    ```

3. Crea el archivo de entorno y la clave de la aplicación:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. Crea una base de datos vacía en MySQL, por ejemplo `provider_g`, con cotejamiento `utf8mb4_unicode_ci`.

5. Configura la conexión en `.env`. El archivo de ejemplo usa SQLite; cámbialo a MySQL:

    ```dotenv
    APP_NAME=Provider-G
    APP_URL=http://localhost:8000
    APP_LOCALE=es

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=provider_g
    DB_USERNAME=tu_usuario
    DB_PASSWORD=tu_contraseña
    ```

6. Crea las tablas y carga los datos iniciales: unidades, productos, roles, permisos y usuarios de prueba.

    ```bash
    php artisan migrate
    php artisan db:seed
    ```

7. Publica el enlace de almacenamiento para que se vean las imágenes de los productos:

    ```bash
    php artisan storage:link
    ```

8. Levanta el entorno de desarrollo. Este comando inicia el servidor de Laravel y Vite:

    ```bash
    composer run dev
    ```

9. Abre `http://localhost:8000`. La raíz redirige al inicio de sesión.

### Notas para desarrollo

- No ejecutes `php artisan optimize` mientras desarrollas. Guarda las rutas y la configuración en caché, y las rutas nuevas no aparecerán. Si ya lo ejecutaste, límpialo con `php artisan optimize:clear`.
- Si un cambio del frontend no aparece, o aparece el error "Unable to locate file in Vite manifest", ejecuta `npm run build` o mantén `composer run dev` activo.

## Usuarios de prueba

El seeder crea un usuario por rol y un solicitante por cada unidad organizativa. Todos usan la contraseña `password`.

| Usuario                         | Rol                      | Unidad             |
| ------------------------------- | ------------------------ | ------------------ |
| `superadmin@provider.com`       | Superadministrador       | Ninguna (ve todas) |
| `compras@provider.com`          | Administrador de compras | Ninguna (ve todas) |
| `solicitante.dipe@provider.com` | Solicitante              | DIPE               |
| `solicitante.dic@provider.com`  | Solicitante              | DIC                |
| `solicitante.dpc@provider.com`  | Solicitante              | DPC                |
| `solicitante.dpgc@provider.com` | Solicitante              | DPGC               |

Cambia estas contraseñas, o elimina estas cuentas, antes de usar el sistema en producción.

## Despliegue en producción

Los pasos son para un servidor Linux con Nginx o Apache, PHP-FPM y MySQL.

1. Copia el código al servidor y entra en la carpeta del proyecto.

2. Instala las dependencias sin las de desarrollo y compila el frontend:

    ```bash
    composer install --no-dev --optimize-autoloader
    npm ci
    npm run build
    ```

3. Crea el `.env` de producción a partir de `.env.example` y ajusta como mínimo:

    ```dotenv
    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://tu-dominio
    APP_LOCALE=es

    DB_CONNECTION=mysql
    DB_HOST=...
    DB_DATABASE=...
    DB_USERNAME=...
    DB_PASSWORD=...

    MAIL_MAILER=smtp
    MAIL_HOST=...
    MAIL_PORT=...
    MAIL_USERNAME=...
    MAIL_PASSWORD=...
    MAIL_FROM_ADDRESS=...
    ```

    El correo solo se necesita para la recuperación de contraseña. Sin correo configurado, un administrador puede cambiar la contraseña desde el módulo de Usuarios.

4. Genera la clave, migra la base de datos y carga los datos iniciales:

    ```bash
    php artisan key:generate
    php artisan migrate --force
    php artisan db:seed --force
    ```

5. Publica el enlace de almacenamiento y guarda la configuración en caché:

    ```bash
    php artisan storage:link
    php artisan optimize
    ```

6. Da permisos de escritura al usuario del servidor web sobre `storage` y `bootstrap/cache`:

    ```bash
    chown -R www-data:www-data storage bootstrap/cache
    chmod -R 775 storage bootstrap/cache
    ```

7. Configura el servidor web para que la raíz del sitio apunte a la carpeta `public/` y para que todas las solicitudes pasen por `public/index.php`.

8. En producción, la contraseña de los usuarios nuevos debe tener al menos 12 caracteres, mayúsculas y minúsculas, números y símbolos, y no puede aparecer en filtraciones conocidas.

### Actualizar una instalación existente

```bash
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan db:seed --class=RolesAndPermissionsSeeder --force
php artisan optimize
```

El seeder de roles y permisos solo agrega permisos nuevos y no quita los que se asignaron desde la interfaz, así que es seguro volver a ejecutarlo.

## Roles y permisos

El acceso a cada módulo depende de **permisos**. Los roles solo agrupan permisos. El superadministrador tiene acceso total sin necesidad de asignarle permisos.

| Rol                      | Uso                                                                                      | Permisos iniciales                                                                                                                     |
| ------------------------ | ---------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| Superadministrador       | Control total del sistema                                                                | Todos                                                                                                                                  |
| Administrador de compras | Unidad de Compras Públicas: catálogos, consulta de todos los planes, entregas y reportes | Ver y gestionar unidades y productos; ver planes de todas las unidades; marcar planes como entregados; generar reportes; ver auditoría |
| Solicitante              | Usuario de una unidad organizativa que reporta sus necesidades                           | Gestionar los planes de su unidad; enviar planes; generar reportes de su unidad                                                        |

Permisos disponibles:

| Permiso                                 | Descripción                                    |
| --------------------------------------- | ---------------------------------------------- |
| `organizational_units.view` / `.manage` | Ver / gestionar unidades organizativas         |
| `products.view` / `.manage`             | Ver / gestionar productos                      |
| `purchase_plans.view_all`               | Ver los planes de todas las unidades           |
| `purchase_plans.manage_own`             | Crear y editar los planes de su propia unidad  |
| `purchase_plans.submit`                 | Enviar planes de compra                        |
| `purchase_plans.deliver`                | Marcar planes como entregados                  |
| `reports.view`                          | Generar reportes                               |
| `users.view` / `.manage`                | Ver / gestionar usuarios                       |
| `roles.view` / `.manage`                | Ver / gestionar roles y sus permisos           |
| `permissions.view` / `.manage`          | Ver / gestionar permisos                       |
| `activity_log.view`                     | Ver auditoría (reservado para una fase futura) |

## Guía de módulos

El menú lateral solo muestra los módulos que el usuario puede usar. El botón **Reportes** aparece en la barra superior.

### Inicio

Resumen del próximo año fiscal: costo total, número de planes, planes enviados y productos activos. Cada usuario solo ve los datos de los planes que tiene permitido consultar.

### Planes de compra

**Ver planes**

1. Entra a **Planificación > Planes de compra**.
2. Filtra por año fiscal, por estado y, si puedes ver todas las unidades, por unidad organizativa.
3. Los planes entregados aparecen al final de la lista, resaltados en verde.

**Crear un plan**

1. Pulsa **Nuevo plan**.
2. La unidad organizativa es la tuya y se muestra como código y nombre completo, por ejemplo `DPC (Dirección de Política Comercial)`. El superadministrador, que no tiene unidad, la elige de una lista.
3. Elige el año del plan. Solo se permiten el año actual y los tres siguientes.
4. Pulsa **Crear plan**. El plan se crea en estado **Borrador**.

Una unidad puede tener varios planes en el mismo año.

**Agregar productos a un plan**

1. Abre el plan desde el listado.
2. En **Agregar producto**, elige el producto. Cada opción muestra su unidad de medida, que también aparece en su propio campo.
3. Escribe el precio unitario (se sugiere el precio de referencia) y la cantidad. El subtotal se calcula mientras escribes.
4. Pulsa **Agregar producto**.

Solo aparecen los productos que la unidad todavía no incluyó en ningún plan de ese año. Mientras el plan esté en borrador, cada línea se puede editar con el ícono de lápiz o quitar con el de papelera.

**Enviar un plan**

1. Con el plan en borrador y al menos un producto, pulsa **Enviar plan**.
2. Confirma en el diálogo. El plan pasa a **Enviado** y queda de solo lectura para todos, incluido el superadministrador.

**Marcar un plan como entregado**

Disponible para el administrador de compras y el superadministrador.

1. Busca un plan **Enviado**.
2. Pulsa el ícono de caja en la fila del listado, o **Marcar como entregado** dentro del plan.
3. Confirma. El plan pasa a **Entregado**, se registra la fecha y se mueve al final del listado.

**Eliminar un plan**

Solo se pueden eliminar planes en borrador, con el botón **Eliminar plan**. También se eliminan sus productos.

### Reportes

1. Pulsa **Reportes** en la barra superior.
2. Indica el rango de fechas (**Desde** y **Hasta**). Se incluyen los planes registrados en ese rango.
3. Si eres administrador o superadministrador, selecciona una o más unidades organizativas, o marca **Todas las unidades**. El solicitante solo puede generar el reporte de su unidad.
4. Opcional: marca **Incluir planes en borrador**. Por defecto solo se incluyen planes enviados y entregados.
5. Pulsa **Generar vista previa**. Verás un resumen y el PDF incrustado.
6. Pulsa **Descargar PDF** para guardarlo, o **Cambiar filtros** para volver al formulario con los mismos datos.

El PDF contiene:

- Costo total por año fiscal.
- Costo total por unidad organizativa, cuando hay más de una unidad.
- Costo total por producto, agrupado por año fiscal, con unidad de medida y cantidad.
- Lista de planes incluidos.
- Total general.

### Productos

Ruta en el menú: **Catálogos > Productos**.

- Filtra por nombre, unidad de medida y estado.
- **Nuevo producto:** nombre, unidad de medida, precio de referencia opcional, imagen opcional y estado.
- **Editar:** usa el ícono de lápiz. Puedes reemplazar o quitar la imagen.
- **Eliminar:** usa el ícono de papelera. Es una baja lógica: el producto deja de aparecer en el catálogo, pero los planes que ya lo incluyen lo conservan.
- Un producto deshabilitado no se puede agregar a planes nuevos.

### Unidades organizativas

Ruta en el menú: **Catálogos > Unidades organizativas**.

- Filtra por nombre, código o estado.
- El código se guarda siempre en mayúsculas y no puede repetirse.
- Solo las unidades activas pueden reportar planes.
- Eliminar es una baja lógica: los planes de la unidad se conservan.

### Usuarios

Ruta en el menú: **Administración > Usuarios**.

- Filtra por nombre o correo, rol y unidad.
- **Nuevo usuario:** nombre, correo, rol, unidad organizativa y contraseña. El usuario queda verificado y puede entrar de inmediato.
- Un **Solicitante** debe tener una unidad asignada.
- Al editar, deja la contraseña vacía para conservar la actual.
- Solo un superadministrador puede crear, editar o asignar el rol de superadministrador.
- No puedes eliminar tu propio usuario ni a un usuario que haya creado planes de compra.

### Roles

Ruta en el menú: **Administración > Roles**.

- Muestra cuántos usuarios y permisos tiene cada rol.
- **Nuevo rol:** escribe un nombre interno en minúsculas con guion bajo, por ejemplo `auditor_interno`. Al crearlo pasas directo a asignarle permisos.
- **Asignar permisos:** pulsa el ícono de llave. Los permisos aparecen agrupados por módulo; puedes marcarlos uno por uno o todo el módulo a la vez. Pulsa **Guardar permisos**.
- Los roles del sistema (superadministrador, administrador de compras y solicitante) no se pueden renombrar ni eliminar, pero sí cambiar sus permisos, salvo el del superadministrador.
- Un rol con usuarios asignados no se puede eliminar.

### Permisos

Ruta en el menú: **Administración > Permisos**.

- Filtra por nombre o módulo.
- Los permisos marcados como **Sistema** los usa la aplicación y no se pueden editar ni eliminar.
- Puedes crear permisos con el formato `modulo.accion`, por ejemplo `reports.export`, para preparar accesos futuros. Un permiso nuevo no tiene efecto hasta que el código lo verifique.

### Ajustes de la cuenta

Desde el menú del usuario, en la parte inferior de la barra lateral:

- **Perfil:** nombre y correo.
- **Seguridad:** cambio de contraseña, autenticación en dos pasos y passkeys.
- **Apariencia:** modo claro, oscuro o según el sistema.

## Reglas de negocio

- Participan cuatro unidades organizativas y un catálogo de diecisiete productos, que se cargan con el seeder.
- Para cada unidad y año, un producto solo puede aparecer una vez, aunque la unidad tenga varios planes en ese año.
- El costo de cada línea es precio unitario por cantidad y lo calcula la base de datos (columna `total`).
- Se calcula el costo total por producto, por plan y por año fiscal.
- El año de un plan va del año actual hasta tres años adelante.
- Flujo del plan: **Borrador** (editable), **Enviado** (solo lectura) y **Entregado** (registrado por compras).

## Desarrollo y calidad de código

Comandos habituales:

| Tarea                        | Comando                                      |
| ---------------------------- | -------------------------------------------- |
| Entorno de desarrollo        | `composer run dev`                           |
| Pruebas                      | `php artisan test`                           |
| Formato PHP                  | `vendor/bin/pint`                            |
| Análisis estático PHP        | `vendor/bin/phpstan analyse`                 |
| Revisión de tipos TypeScript | `npm run types:check`                        |
| Formato y lint del frontend  | `npm run check:fix`                          |
| Compilar el frontend         | `npm run build`                              |
| Regenerar rutas tipadas      | `php artisan wayfinder:generate --with-form` |

Convenciones del proyecto:

- Todo lo que vive en la base de datos (tablas, columnas, valores de roles y permisos) está en inglés.
- Los campos con valores fijos usan enums PHP en `app/Enums`, por ejemplo `UnitOfMeasure`, `PurchasePlanStatus`, `PermissionName` y `RoleName`. El archivo `resources/js/lib/permissions.ts` replica los permisos para el frontend y debe mantenerse sincronizado.
- Los códigos se guardan siempre en mayúsculas.
- Los catálogos usan baja lógica (soft deletes).
- La validación vive en Form Requests (`app/Http/Requests`) y los datos que llegan a las páginas pasan por API Resources (`app/Http/Resources`).
- En el frontend, los permisos se consultan con el composable `useHasPermission` y los formatos de moneda, número y fecha con `useFormatters`.

Estructura relevante:

```text
app/
  Actions/Reports/        Armado de datos del reporte
  Concerns/               Reglas de validación compartidas
  Enums/                  Enums de dominio, roles y permisos
  Http/Controllers/       Controladores
  Http/Requests/          Validaciones (Form Requests)
  Http/Resources/         API Resources para las páginas
  Models/                 Modelos Eloquent
  Policies/               Política de acceso a planes
database/
  migrations/             Esquema de la base de datos
  seeders/                Unidades, productos, roles, permisos y usuarios
resources/
  js/pages/               Páginas Inertia (Vue)
  js/components/          Componentes reutilizables
  js/composables/         useHasPermission, useFormatters, useTableFilters
  views/reports/          Plantilla del PDF
tests/Feature/            Pruebas con Pest
```

## Respaldo de la base de datos

El proyecto incluye un respaldo de la base de datos en:

```text
public/db-backups/provider_g_2026-12-04.sql
```

Para cargarlo en una instalación nueva, crea la base vacía `provider_g` y restáuralo con el comando de restauración de abajo. Con eso no hace falta ejecutar `php artisan migrate` ni `php artisan db:seed`.

> **Importante:** todo lo que está dentro de `public/` lo puede descargar cualquier persona que conozca la URL, por ejemplo `https://tu-dominio/db-backups/provider_g_2026-12-04.sql`. El respaldo contiene correos y contraseñas cifradas de los usuarios. Antes de desplegar en producción, saca la carpeta `db-backups` de `public/`, por ejemplo a `storage/app/private/`.

Para crear un respaldo de MySQL:

```bash
mysqldump -u <usuario> -p --single-transaction --routines provider_g > provider_g.sql
```

Para restaurarlo en una base vacía:

```bash
mysql -u <usuario> -p provider_g < provider_g.sql
```
