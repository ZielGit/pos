# POS — Sistema de Punto de Venta

Aplicación web de punto de venta (POS) desarrollada en **PHP** con arquitectura **MVC** sencilla, **MySQL/MariaDB** y la plantilla **AdminLTE 3**. Permite administrar usuarios, categorías, productos, clientes y ventas, generar facturas en PDF, imprimir códigos de barras y consultar reportes de ventas.

---

## Tabla de contenidos

- [Tecnologías](#tecnologías)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Configuración (.env)](#configuración-env)
- [Credenciales de acceso](#credenciales-de-acceso)
- [Funcionalidades](#funcionalidades)
- [Perfiles y permisos](#perfiles-y-permisos)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Rutas](#rutas)
- [Endpoints AJAX](#endpoints-ajax)
- [Base de datos](#base-de-datos)
- [Desarrollo](#desarrollo)
- [Limitaciones conocidas](#limitaciones-conocidas)

---

## Tecnologías

| Capa | Herramientas |
|---|---|
| Backend | PHP 8.1+, PDO (MySQL) |
| Base de datos | MySQL 5.7+ / MariaDB 10.4+ |
| Plantilla | AdminLTE 3 (Bootstrap 4) — incluida en `public/adminlte` |
| Dependencias PHP (Composer) | `vlucas/phpdotenv` (configuración), `tecnickcom/tcpdf` (facturas PDF), `maximebf/debugbar` (solo desarrollo) |
| Dependencias JS (npm) | jQuery, Select2, SweetAlert2, JsBarcode |
| Plugins AdminLTE | DataTables, Chart.js, Moment, Daterangepicker, InputMask, iCheck Bootstrap |
| CDN | jQuery Number, jQuery.print |

## Requisitos

- Servidor Apache con `mod_rewrite` habilitado y `AllowOverride All` (por ejemplo **WampServer**, XAMPP o Laragon).
- PHP **8.1** o superior con las extensiones `pdo_mysql` y `gd` (redimensionado de imágenes).
- MySQL o MariaDB.
- [Composer](https://getcomposer.org/).
- [Node.js / npm](https://nodejs.org/) (solo para instalar las librerías JS).

## Instalación

1. **Clonar el proyecto**:

   ```bash
   git clone https://github.com/ZielGit/pos.git
   cd pos
   ```

2. **Instalar dependencias**:

   ```bash
   composer install
   npm install
   ```

   > En producción usa `composer install --no-dev` (el Debugbar no se instalará y la aplicación lo detecta automáticamente).

3. **Crear la base de datos** e importar el script incluido:

   ```bash
   mysql -u root -p -e "CREATE DATABASE pos CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;"
   mysql -u root -p pos < pos.sql
   ```

   También puedes crearla e importarla desde phpMyAdmin.

4. **Configurar el entorno**: copia `.env.example` a `.env` y ajusta los valores (ver [Configuración](#configuración-env)).

   ```bash
   cp .env.example .env
   ```

5. **Crear las carpetas de imágenes** (están excluidas del repositorio) y dar permisos de escritura al servidor web:

   ```
   public/img/products/   ← fotos de productos
   public/img/users/      ← fotos de usuarios
   ```

6. **Abrir la aplicación** en el navegador:

   ```
   http://localhost/pos/
   ```

   Funciona tanto en una subcarpeta (`localhost/pos/`) como en un virtual host propio.

## Configuración (.env)

La configuración se carga con **phpdotenv** desde `config/bootstrap.php`. Si el archivo `.env` no existe, la aplicación muestra un aviso para crearlo.

| Variable | Descripción | Valor por defecto |
|---|---|---|
| `APP_NAME` | Título de la aplicación (pestaña del navegador) | `Point of Sale` |
| `APP_ENV` | Entorno: `local` o `production` | `local` |
| `APP_DEBUG` | Muestra errores de PHP en pantalla (`false` en producción) | `true` |
| `APP_TIMEZONE` | Zona horaria usada en fechas de ventas y logins | `America/Lima` |
| `DB_HOST` | Servidor de base de datos | `localhost` |
| `DB_PORT` | Puerto | `3306` |
| `DB_NAME` | Nombre de la base de datos | `pos` |
| `DB_USER` | Usuario | `root` |
| `DB_PASS` | Contraseña (puede ir vacía) | — |
| `DB_CHARSET` | Juego de caracteres de la conexión | `utf8mb4` |
| `DEBUGBAR_ENABLED` | Muestra PHP Debugbar (requiere dependencias dev) | `false` |

Desde el código se leen con el helper `env('CLAVE', $default)`, que convierte `true`/`false` a booleanos.

## Credenciales de acceso

Usuarios en el script `pos.sql`:

| Usuario | Contraseña | Perfil |
|---|---|---|
| `admin` | `admin` | Administrador |
| `UserMiguel` | `UserMiguel` | Vendedor |
| `UserJorge` | `UserJorge` | Especial |

## Funcionalidades

### Inicio (dashboard)
- Tarjetas resumen: total de ventas, número de categorías, clientes y productos.
- Gráfico de ventas, productos más vendidos y productos agregados recientemente (solo Administrador).

### Usuarios
- Crear, editar y eliminar usuarios con foto de perfil (JPG/PNG, redimensionada a 500×500).
- Activar / desactivar usuarios (un usuario inactivo no puede ingresar).
- Validación en vivo para no repetir el nombre de usuario.
- Registro de la fecha del último login.

### Categorías
- Crear, editar y eliminar categorías.

### Productos
- Listado con DataTables cargado por AJAX.
- Crear, editar y eliminar productos con imagen (JPG/PNG, máx. 2 MB).
- **Código generado automáticamente** a partir de la categoría, o ingresado manualmente.
- **Precio de venta calculado por porcentaje** sobre el precio de compra (activable/desactivable con un checkbox).
- Indicador de stock por colores (bajo / medio / suficiente).
- Impresión de **código de barras** (JsBarcode).

### Clientes
- Crear, editar y eliminar clientes (documento, email, teléfono, dirección, fecha de nacimiento).
- Registro automático de número de compras y fecha de última compra.
- Alta rápida de clientes desde la pantalla de venta.

### Ventas
- **Crear venta**: búsqueda de productos en tabla, cantidades con control de stock, impuesto (%), total y método de pago (Efectivo, Tarjeta de crédito, Tarjeta de débito).
- **Editar venta**: modifica productos y cantidades recalculando stock y compras del cliente.
- **Eliminar venta**: devuelve el stock a los productos y actualiza las compras del cliente.
- Filtro de ventas por **rango de fechas**.
- **Factura en PDF** generada con TCPDF.

### Reportes (solo Administrador)
- Gráfico de ventas por rango de fechas.
- Productos más vendidos.
- Ranking de vendedores y compradores.
- Descarga del reporte de ventas en **Excel** (`.xls`).

## Perfiles y permisos

| Módulo | Administrador | Especial | Vendedor |
|---|:---:|:---:|:---:|
| Inicio (dashboard completo) | ✅ | Bienvenida | Bienvenida |
| Usuarios | ✅ | ❌ | ❌ |
| Categorías | ✅ | ✅ (sin eliminar) | ❌ |
| Productos | ✅ | ✅ (solo editar) | ❌ |
| Clientes | ✅ | ❌ | ✅ (sin eliminar) |
| Ventas (administrar / crear) | ✅ | ❌ | ✅ (sin eliminar) |
| Reportes | ✅ | ❌ | ❌ |

## Estructura del proyecto

```
pos/
├── ajax/                     # Endpoints AJAX (respuestas JSON)
├── config/
│   └── bootstrap.php         # Autoload, carga de .env, helper env(), zona horaria
├── controllers/              # Lógica de cada módulo (Category, Client, Product, Sale, User, Layout)
├── models/                   # Acceso a datos con PDO
│   └── conexion.php          # Conexión a la BD usando variables de .env
├── public/
│   ├── adminlte/             # Plantilla AdminLTE 3 y sus plugins
│   ├── images/               # Imágenes estáticas
│   ├── img/                  # Imágenes subidas: productos y usuarios (no versionado)
│   └── js/                   # Scripts de cada módulo
├── views/
│   ├── layouts/              # layout, navbar, sidebar, footer
│   └── modulos/              # Páginas de cada ruta
│       ├── inicio/           # Componentes del dashboard
│       └── reportes/         # Gráficos, factura PDF, código de barras
├── .env.example              # Plantilla de configuración
├── .htaccess                 # URLs amigables y bloqueo de .env
├── composer.json
├── index.php                 # Punto de entrada
├── package.json
└── pos.sql                   # Esquema y datos de ejemplo
```

## Rutas

Las URLs amigables se resuelven con `.htaccess` (`/pos/<ruta>` → `index.php?ruta=<ruta>`):

| Ruta | Página |
|---|---|
| `inicio` | Dashboard |
| `usuarios` | Administrar usuarios |
| `categorias` | Administrar categorías |
| `productos` | Administrar productos |
| `clientes` | Administrar clientes |
| `ventas` | Administrar ventas |
| `crear-venta` | Nueva venta |
| `editar-venta` | Editar venta (`?idVenta=`) |
| `reportes` | Reportes de ventas |
| `salir` | Cerrar sesión |

Cualquier otra ruta muestra la página 404. Sin sesión iniciada se muestra el login.

## Endpoints AJAX

| Archivo | Uso |
|---|---|
| `ajax/usuarios.ajax.php` | Datos de usuario para editar, activar/desactivar, validar usuario repetido |
| `ajax/categorias.ajax.php` | Datos de categoría para editar |
| `ajax/productos.ajax.php` | Generar código por categoría, datos de producto, listado de productos |
| `ajax/clientes.ajax.php` | Datos de cliente para editar |
| `ajax/datatable-productos.ajax.php` | Tabla del módulo Productos |
| `ajax/datatable-productos-venta.ajax.php` | Tabla de productos en Crear / Editar venta |

## Base de datos

Script: `pos.sql`. Tablas principales:

| Tabla | Contenido |
|---|---|
| `usuarios` | Usuarios del sistema, perfil, foto, estado y último login |
| `categorias` | Categorías de productos |
| `productos` | Productos, stock, precios y cantidad vendida |
| `clientes` | Clientes, número de compras y última compra |
| `ventas` | Ventas; los productos se guardan como JSON en la columna `productos` |

## Desarrollo

- **Debugbar**: con `DEBUGBAR_ENABLED=true` en `.env` (y dependencias dev instaladas) aparece la barra de depuración en la parte inferior.
- **Errores**: con `APP_DEBUG=true` se muestran en pantalla; en producción usa `false`.
- **Assets**: las rutas a librerías son relativas a la raíz del proyecto (`node_modules/...`, `public/...`).

## Licencia

Este proyecto se distribuye bajo la Licencia MIT. Vea el archivo [LICENSE.md](LICENSE.md) para más detalles.

## Autor

**Frans J. Vilcahuamán Rojas**
- GitHub: [@ZielGit](https://github.com/ZielGit)
- LinkedIn: [in/frans-vilcahuaman](https://www.linkedin.com/in/frans-vilcahuaman/)
