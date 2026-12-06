# Daw2mvc — CUPRAEATS

Aplicación web de pedidos de restaurante desarrollada en PHP con arquitectura **MVC** (sin framework). Incluye carta de productos, personalización de hamburguesas y complementos, menús/ofertas configurables, carrito, pedidos, registro e inicio de sesión de usuarios y un panel de administración con API.

## Requisitos

- PHP 8+ con extensión `mysqli`
- MySQL 8.0.16+ (según la cabecera de `practica_tienda.sql`); en local se usa el contenedor Docker `mysql-db` (imagen `mysql:8.0`)
- Apache (XAMPP) o el servidor embebido de PHP
- Navegador con conexión a internet para cargar Bootstrap desde el CDN

## 1. Crear la base de datos

La base de datos local se ejecuta en un contenedor Docker llamado `mysql-db` (imagen `mysql:8.0`). El puerto `3307` del host está mapeado al `3306` del contenedor, que es el puerto configurado en `config/dataBase.php`.

Comprueba que está en marcha:

```bash
docker ps --filter name=mysql-db
```

Si está parado, arráncalo:

```bash
docker start mysql-db
```

Después, utiliza el fichero `practica_tienda.sql` desde phpMyAdmin o tu cliente SQL.

El script crea la base `practica_tienda`, su esquema (22 tablas) y los datos iniciales de productos, ingredientes, menús, ofertas y usuarios.

Ajusta los parámetros de conexión (host, puerto, usuario, contraseña y nombre de la base) en `config/dataBase.php`.

> En un hosting compartido puede que no tengas permisos para `CREATE DATABASE`; en ese caso crea la base desde el panel y elimina o comenta las líneas `DROP DATABASE`, `CREATE DATABASE` y `USE` del script antes de importarlo.

## 2. Arrancar la web

La URL base, el controlador por defecto y la acción por defecto están en `config/parameters.php` (`url`, `default_controller` y `default_action`). Actualmente la URL base es `http://localhost/Daw2mvc/`.

### Con XAMPP

1. Copia el proyecto en `C:\xampp\htdocs\Daw2mvc`.
2. Arranca Apache desde el panel de XAMPP y asegúrate de que el contenedor `mysql-db` está en marcha (`docker start mysql-db`).
3. Abre [http://localhost/Daw2mvc/](http://localhost/Daw2mvc/).

### Con el servidor embebido de PHP

```bash
php -S localhost:8000
```

Abre [http://localhost:8000/index.php?controller=home](http://localhost:8000/index.php?controller=home). Si quieres que la raíz redirija correctamente, cambia `url` en `config/parameters.php` a `http://localhost:8000/`.

## Estructura

| Carpeta / archivo | Rol |
|-------------------|-----|
| `index.php` | Front controller (router) |
| `config/parameters.php` | URL base y controlador/acción por defecto |
| `config/dataBase.php` | Conexión a la base de datos con `mysqli` |
| `controllers/` | Controladores: `HomeController`, `CartaController`, `OfertasController`, `CarritoController`, `UsuarioController`, `AdminController` |
| `models/` | Entidades: `Producto`, `Categoria`, `Usuario` |
| `daos/` | Acceso a datos: `ProductoDAO`, `CategoriaDAO`, `UsuarioDAO`, `PedidoDAO`, `MenuDAO`, `IngredienteDAO`, `HamburguesaDAO`, `ComplementoDAO`, `PostreDAO`, `BebidaDAO` |
| `views/` | Vistas y layout `main.php` |
| `css/` | Hojas de estilo (incluye `fonts/`) |
| `js/` | Scripts de cliente: `admin.js`, `personalizar.js` |
| `img/` | Imágenes (`carta/`, `home/`, `global/`, `carrito/`) |
| `practica_tienda.sql` | Esquema y datos iniciales de la base de datos |

En la raíz también están `PREGUNTAS.md` y `MySQL Docker.session.sql`.

## Rutas de ejemplo

- Inicio: `index.php?controller=home&action=index`
- Carta: `index.php?controller=carta&action=index` (filtro por categoría: `&categoria=1`)
- Ofertas: `index.php?controller=ofertas&action=index`
- Configurar oferta: `index.php?controller=ofertas&action=configurar&paso=0`
- Carrito: `index.php?controller=carrito&action=index`
- Añadir producto: `index.php?controller=carrito&action=add&id=1`
- Personalizar producto: `index.php?controller=carrito&action=personalizar&id=1`
- Entrega: `index.php?controller=carrito&action=entrega`
- Pago: `index.php?controller=carrito&action=pago`
- Login: `index.php?controller=usuario&action=login`
- Registro: `index.php?controller=usuario&action=registro`
- Perfil: `index.php?controller=usuario&action=perfil`
- Panel de administración: `index.php?controller=admin&action=index`
- API del panel: `index.php?controller=admin&action=api`

Las rutas de perfil y administración requieren sesión iniciada; el panel de administración requiere rol `admin`.

## ✅ Checklist del proyecto

Resumen: **37 cumplidos**, **14 parciales**, **19 no encontrados** y **15 no verificables** (85 puntos).

Estados: **Cumplido** = implementado; **Parcial** = existe pero incompleto; **No encontrado** = no implementado; **No verificable** = requiere evidencia externa (GitHub, hosting, IDE, presentación o valoración visual).

### 📅 Fechas y entrega

| Punto | Estado | Evidencia / motivo |
|---|---|---|
| Subir el proyecto a GIT antes del 29/11/2026 | Cumplido | Repo Git con remoto GitHub; primer commit `2bb427e` del 23/10/2026. |
| Preparar la presentación | No verificable | No hay `.pptx`, `.pdf` ni documento de presentación en el repo. |
| Consultar la cuadrícula | No verificable | Dato externo al código. |

### 🌐 Web · Parte de usuario

| Punto | Estado | Evidencia / motivo |
|---|---|---|
| Registro de usuarios | Cumplido | `controllers/UsuarioController.php:13,37`; `views/registro.php`. |
| Inicio de sesión con sesiones PHP | Cumplido | `index.php:2` (`session_start`); `UsuarioController.php:19`. |
| Cierre de sesión | Cumplido | `UsuarioController.php:80`; `views/main.php:84`. |
| Navegación por los distintos paneles | Cumplido | `views/main.php:15-106`; controladores y vistas por sección. |
| Consultar y seleccionar productos | Cumplido | `CartaController.php:11`; `views/carta.php:53,109`; `CarritoController.php:14`. |
| Carrito: acumular, consultar, modificar y eliminar | Cumplido | `CarritoController.php:8` (index), `:14` (add), `:323` (cantidad), `:205` (eliminar). |
| Solo finalizar compra con sesión iniciada | Cumplido | `CarritoController.php:219` y `:271` comprueban `$_SESSION['usuario']`. |
| Personalizar producto: añadir/eliminar ingredientes | Cumplido | `CarritoController.php:50,69`; `views/personalizar.php`; `js/personalizar.js`. |
| Recalcular precio según ingredientes | Cumplido | Servidor: `CarritoController.php:90-145`; cliente: `js/personalizar.js:37-96`. |
| Varias ofertas, diseñadas individualmente | Parcial | Menús configurables en `OfertasController.php:11-149`; la tabla `ofertas` (`practica_tienda.sql:165`) no se usa en PHP. |
| Añadir ofertas al carrito | Cumplido | `OfertasController.php:173-231` (`finalizarMenuEnCarrito`). |
| Confirmar y finalizar pedido | Cumplido | `CarritoController.php:269`; `PedidoDAO::crearPedido`. |
| Mostrar el último pedido al volver a entrar | Parcial | `views/perfil.php` muestra el historial completo, no específicamente el último. |
| Panel de usuario: modificar datos personales | Cumplido | Formulario editable en `views/perfil.php`; `UsuarioController::actualizarPerfil`; `UsuarioDAO::getById` y `actualizarPerfil`; actualiza `$_SESSION['usuario']`. |
| Panel de usuario: ver pedidos realizados | Cumplido | `UsuarioController::perfil`; `views/perfil.php` (pestaña «Mis Pedidos»). |
| Promoción por comprar una cantidad determinada | No encontrado | Solo existe el `2x1` en SQL (`practica_tienda.sql:738`) sin lógica de aplicación; no hay descuento por cantidad. |

### 🏗️ Estructura y código

| Punto | Estado | Evidencia / motivo |
|---|---|---|
| Patrón MVC | Cumplido | `index.php` como front controller; carpetas `controllers/`, `models/`, `views/`. |
| POO: clases, polimorfismo y clases estáticas | Cumplido | `models/Producto.php:3`, `models/Usuario.php:3`; DAOs estáticos; `daos/HamburguesaDAO.php:4` hereda de `ProductoDAO`. |
| Correcta integración PHP-HTML | Cumplido | Vistas PHP con HTML en `views/*.php`. |
| Código comentado, legible y optimizado | Parcial | Hay comentarios puntuales (`CarritoController.php:104,113,129`) pero muchos archivos sin docblocks. |
| Estructura lógica de carpetas | Cumplido | `config/`, `controllers/`, `daos/`, `models/`, `views/`, `css/`, `js/`, `img/`. |

### 🛠️ Panel de administración

| Punto | Estado | Evidencia / motivo |
|---|---|---|
| Rol Administrador | Cumplido | `AdminController.php:12-18`; `rol ENUM('usuario','admin')` en `practica_tienda.sql:27`. |
| Login del admin mediante endpoint de la API | Parcial | El login es formulario POST en `UsuarioController.php:19`; la API solo valida sesión (`AdminController.php:30-34`). |
| Sesión en localStorage o sessionStorage | No encontrado | No hay `localStorage`/`sessionStorage` en `js/`; se usa sesión PHP (`index.php:2`). |
| Todo dinámico, sin recargar la página | Cumplido | `js/admin.js:2` usa `fetch`; pestañas Bootstrap en `views/admin.php:22-52`. |
| Listar productos y pedidos (asíncrono) | Cumplido | `AdminController.php:77` (productos) y `:133` (pedidos); render en `js/admin.js`. |
| Modificar productos y pedidos | Parcial | Productos: CRUD completo (`AdminController.php:77-101`) con marca `personalizable` e ingredientes por defecto (`ProductoDAO::crearJson/actualizarJson`); pedidos: solo estado/pago (`:136-138`). |
| Ordenar productos y pedidos | Cumplido | `js/admin.js:43-61` y `:63-82`; cabeceras `sortable` en `views/admin.php:132+`. |
| Añadir/eliminar productos de un pedido y modificar precio final | No encontrado | `AdminController.php:133-143` solo actualiza estado/estado_pago y elimina el pedido completo. |
| Filtrar por nombre, ID, precio, etc. | Parcial | `js/admin.js:107-117` (productos), `:595-607` (pedidos), `:707-718` (usuarios); no hay filtro por precio. |
| Listar usuarios | Cumplido | `AdminController.php:145-147`; `js/admin.js:707`. |
| Historial de pedidos de cada usuario | Parcial | El admin lista todos los pedidos con su usuario; no hay vista/endpoint de historial por usuario. |
| Cambiar entre vistas sin recargar | Cumplido | Pestañas Bootstrap en `views/admin.php:22-52`. |
| DOM: obtener, crear y modificar elementos | Cumplido | `getElementById`, `innerHTML`, `createElement` en `js/admin.js` y `js/personalizar.js`. |
| Eventos: clics, formularios, inputs | Cumplido | `js/admin.js:63`; `js/personalizar.js:143-163`. |
| Funciones de orden superior: map, filter, reduce | Parcial | `map`/`filter` en `js/admin.js:119-120,126,612,723`; no hay `reduce`. |
| POO: mínimo 2 clases | No encontrado | No hay ninguna `class` en `js/`; en PHP sí hay clases (`models/`). |
| Clase específica para gestionar las vistas | No encontrado | No hay clase JS de vistas; los controladores PHP incluyen las vistas directamente. |
| Storage: sesión + segundo uso justificado | Parcial | Sesión PHP en `index.php:2`; no hay un segundo uso de storage web. |
| fetch o axios para enviar y obtener datos | Cumplido | `js/admin.js:2` y llamadas `fetch`. |
| API en PHP para toda la comunicación | Cumplido | `AdminController.php:28` (`api`); el panel usa la API para sus recursos. |
| (Opcional) Funcionalidades extra con valor | Cumplido | Ordenación, filtros, CRUD y resumen de ingresos/pedidos en `AdminController.php:44-63`. |

### 🎨 Diseño

| Punto | Estado | Evidencia / motivo |
|---|---|---|
| Moodboard | No encontrado | No hay imágenes ni documento de moodboard en el repo. |
| Prototipo de escritorio a 1080px | No encontrado | No hay prototipo (Figma/PDF/imagen) en el repo. |
| Home: header + 4 secciones (o banner + 3) + footer | Cumplido | `views/home.php:12` banner, `:27`, `:178`, `:216` (3 secciones) y footer en `views/main.php:106`. |
| Home responsive para móvil (430x932) | Parcial | `.destacados-grid` fijo a 4 columnas (`css/home.css:209-213`); no hay `@media` en `home.css`. |
| Página de productos/carta | Cumplido | `CartaController.php:11`; `views/carta.php`. |
| Página de detalle de producto con ingredientes | Cumplido | `CarritoController.php:50`; `views/personalizar.php`. |
| Proceso de compra: carrito y finalizar con precio e impuestos | Parcial | Se muestra IVA 10% (`views/carrito.php`) pero el total no lo suma; sí se aplica el descuento `CUPRAEATS` del 10% en carrito, entrega, pago y `PedidoDAO::crearPedido`. |
| Uso correcto de imágenes | Cumplido | Carpetas `img/carta`, `img/home`, `img/global`, `img/carrito`; uso en vistas. |
| Uso tipográfico adecuado | Cumplido | Fuentes `CupraScreen` en `css/fonts/`. |
| Principio de semejanza | No verificable | Valoración visual/subjetiva sin documento de diseño. |
| Principio de continuidad | No verificable | Valoración visual/subjetiva. |
| Principio de simetría | No verificable | Valoración visual/subjetiva. |
| Principio de proximidad | No verificable | Valoración visual/subjetiva. |
| Principio de contraste | No verificable | Valoración visual/subjetiva. |
| Web final con HTML, CSS y Bootstrap | Cumplido | Bootstrap por CDN en `views/main.php:8,10`; `css/` y `js/`. |

### 🗄️ Base de datos

| Punto | Estado | Evidencia / motivo |
|---|---|---|
| BD que almacene la información de la web | Cumplido | `practica_tienda.sql`; 22 tablas (`CREATE TABLE`). |
| BD en un contenedor Docker | Cumplido | `docker ps`: contenedor `mysql-db`, imagen `mysql:8.0`, `3307->3306/tcp`; `config/dataBase.php` usa el puerto 3307. |
| Diagrama entidad-relación | No encontrado | No hay diagramas ni PDF/imágenes en el repo. |
| Diagrama relacional | No encontrado | No hay diagramas ni PDF/imágenes en el repo. |

### 🖥️ Servicios web

| Punto | Estado | Evidencia / motivo |
|---|---|---|
| Plugins útiles en el IDE | No verificable | No hay `.vscode/`, `.idea/` ni documentación de plugins. |
| Entorno local con depurador PHP | No verificable | No hay `launch.json` ni configuración Xdebug. |
| Elegir y configurar un servidor web | Parcial | `config/parameters.php` apunta a XAMPP (`http://localhost/Daw2mvc/`); no hay configuración de Apache/Nginx en el repo. |
| Subida vía FTP | No verificable | No hay evidencia en el repo. |
| Dominio público | No verificable | No hay evidencia en el repo. |

### 🐙 GitHub

| Punto | Estado | Evidencia / motivo |
|---|---|---|
| Todo en el repo: memoria, código, BD… | Parcial | Código y `practica_tienda.sql` sí; no hay memoria ni diagramas. |
| Acceso para todos los profesores | No verificable | Dato de configuración del repositorio en GitHub. |
| Link del proyecto en la memoria | No verificable | No existe memoria en el repo. |
| No trabajar directamente en main | No encontrado | Los commits están directamente en `main`; `git log --merges` no devuelve merges (incumplido). |
| Ramas por funcionalidad, tarea o corrección | Parcial | Solo existen `main` y `preparar-hosting` (`git branch -a`). |
| Fusionar con main todos los push | No encontrado | No hay commits de merge (`git log --merges` vacío). |
| Correcciones completas, abordando todos los problemas | No verificable | Requiere revisión del histórico y de los issues. |

### 📄 Documentación (memoria)

| Punto | Estado | Evidencia / motivo |
|---|---|---|
| Título | No encontrado | No hay memoria (`.pdf`, `.docx`, `.md` de memoria) en el repo. |
| Índice | No encontrado | No hay memoria. |
| Diagrama de clases e interacción | No encontrado | No hay diagramas. |
| Diagramas E-R y relacional | No encontrado | No hay diagramas. |
| Explicaciones detalladas y vocabulario adecuado | No encontrado | No hay memoria. |
| Sin faltas de ortografía y bien estructurada | No encontrado | No hay memoria. |
| Bibliografía / webgrafía | No encontrado | No hay memoria. |
| Anexos | No encontrado | No hay memoria. |
| Entregarla en la fecha de entrega | No verificable | Dato externo al repo. |

### Resumen

| Estado | Total |
|---|---:|
| Cumplido | 36 |
| Parcial | 14 |
| No encontrado | 20 |
| No verificable | 15 |
| **Total** | **85** |
