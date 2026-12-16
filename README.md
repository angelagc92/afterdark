# Afterdark

Biblioteca digital en la que es posible explorar un catálogo de libros, consultar la ficha de cada obra y, con sesión iniciada, añadir, editar y eliminar las propias fichas.

> Proyecto académico desarrollado para el ciclo DAW (Desarrollo de Aplicaciones Web).

## Características principales

- Catálogo de libros en inicio, explorar y novedades.
- Ficha de detalle con portada, autor, género principal, año de publicación y descripción.
- Exploración paginada con:
  - Ordenación por fecha de publicación o título.
  - Selección de libros por página.
  - Preferencias recordadas mediante cookies.
- Registro e inicio de sesión con usuario y contraseña.
- Gestión de libros por usuarios autenticados:
  - Crear libros con portada.
  - Editar los libros propios.
  - Eliminar los libros propios.
  - Acceso rápido mediante iconos en las tarjetas y acciones en la ficha.
- Asignación de un género principal desde un catálogo existente.
- Subida de portadas en JPG, PNG o WebP, con validación de tipo y tamaño.
- Formulario de contacto funcional mediante SMTP.
- Páginas de error 403, 404 y 500.

## Stack tecnológico

| Área | Tecnología |
|---|---|
| Backend | PHP 8.2 |
| Base de datos | MariaDB / MySQL |
| Acceso a datos | PDO con sentencias preparadas |
| Frontend | HTML y Tailwind CSS mediante CDN |
| JavaScript | Vanilla JavaScript |
| Correo | PHPMailer |
| Dependencias | Composer |
| Entorno local | XAMPP |

## Requisitos

- PHP 8.2 o superior.
- MariaDB o MySQL.
- Servidor Apache, por ejemplo XAMPP.
- Composer para instalar las dependencias PHP.
- Conexión a Internet para cargar Tailwind CSS, las fuentes y utilizar el servidor SMTP del formulario de contacto.

## Instalación

### 1. Obtener el proyecto

Clona el repositorio o copia la carpeta del proyecto dentro del directorio web de XAMPP, por ejemplo:

```text
C:\xampp\htdocs\Afterdark
```

### 2. Instalar dependencias

Desde la raíz del proyecto:

```powershell
composer install
```

La única dependencia actual es PHPMailer, utilizada para el formulario de contacto.

### 3. Configurar el entorno

Copia `config/.env.example` a `config/.env` y ajusta sus valores:

```ini
BASE_PATH=

DB_HOST=localhost
DB_PORT=3306
DB_NAME=afterdark
DB_USER=root
DB_PASS=

SESSION_IDLE_MINUTES=30
```

Para que el formulario de contacto pueda enviar correos, añade también la configuración SMTP en el `.env` local:

```ini
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USERNAME=tu-correo@ejemplo.com
SMTP_PASSWORD=tu-contraseña-de-aplicacion
SMTP_FROM_EMAIL=tu-correo@ejemplo.com
SMTP_FROM_NAME=Afterdark
SMTP_TO_EMAIL=tu-correo@ejemplo.com
```

### 4. Importar la base de datos

Importa `database/afterdark.sql` desde phpMyAdmin o desde MySQL. El volcado crea la base de datos `afterdark`, las tablas principales y los datos iniciales del catálogo.

### 5. Ejecutar la aplicación

Arranca Apache y MySQL en XAMPP y abre la ruta del proyecto, por ejemplo:

```text
http://localhost/Afterdark/index.php
```

## Variables de entorno

| Variable | Obligatoria | Descripción |
|---|---:|---|
| `BASE_PATH` | No | Ruta URL de la aplicación si no puede detectarse automáticamente. |
| `DB_HOST` | Sí | Host de la base de datos. |
| `DB_PORT` | Sí | Puerto de la base de datos. |
| `DB_NAME` | Sí | Nombre de la base de datos. |
| `DB_USER` | Sí | Usuario de la base de datos. |
| `DB_PASS` | Sí | Contraseña de la base de datos. |
| `SESSION_IDLE_MINUTES` | No | Minutos de inactividad antes de cerrar la sesión. |
| `SMTP_HOST` | Solo contacto | Servidor SMTP. |
| `SMTP_PORT` | Solo contacto | Puerto SMTP. |
| `SMTP_USERNAME` | Solo contacto | Cuenta SMTP. |
| `SMTP_PASSWORD` | Solo contacto | Contraseña o contraseña de aplicación SMTP. |
| `SMTP_FROM_EMAIL` | Solo contacto | Dirección remitente. |
| `SMTP_FROM_NAME` | Solo contacto | Nombre visible del remitente. |
| `SMTP_TO_EMAIL` | Solo contacto | Dirección de destino del formulario. |

## Rutas principales

| Ruta | Descripción |
|---|---|
| `index.php` | Portada con los libros más recientes. |
| `index.php?page=explorar` | Catálogo completo con ordenación, paginación y libros por página configurables. |
| `index.php?page=novedades` | Últimos libros incorporados. |
| `index.php?page=libro&id=1` | Ficha detallada de un libro. |
| `index.php?page=registro` | Registro de nuevos usuarios. |
| `index.php?page=login` | Inicio de sesión. |
| `index.php?page=logout` | Cierre de sesión mediante POST. |
| `index.php?page=anadir-libro` | Crear un libro. Requiere sesión. |
| `index.php?page=editar-libro&id=1` | Editar un libro propio. |
| `index.php?page=eliminar-libro&id=1` | Acción interna de eliminación mediante POST. |
| `index.php?page=contacto` | Formulario de contacto. |
| `index.php?page=error&code=404` | Página de error. |

## Roles y permisos actuales

- **Visitantes:** pueden explorar el catálogo, consultar fichas y utilizar el formulario de contacto.
- **Usuarios autenticados:** pueden crear libros y aparecen las acciones de edición y eliminación únicamente en sus propios libros.
- **Propietarios:** pueden editar y eliminar sus libros.
- **Administrador:** la tabla `users` ya dispone del campo `admin`, pero todavía no hay una interfaz de administración ni privilegios especiales implementados.

La visibilidad de botones no sustituye a la seguridad: los controladores de creación, edición y eliminación vuelven a comprobar la sesión y la propiedad en el servidor.

## Base de datos

Las tablas principales son:

- `users`: cuentas locales y datos preparados para proveedores sociales.
- `books`: fichas del catálogo.
- `genres`: catálogo de géneros disponibles.

Cada libro tiene un único `genre_id` principal con clave foránea hacia `genres`. Si un género desaparece, el libro se conserva con `genre_id = NULL`.

## Estructura del proyecto

```text
Afterdark/
├── config/                  # Configuración, entorno y conexión PDO
├── controllers/             # Controladores y lógica de aplicación
│   └── oauth/               # Reservado para la siguiente fase
├── database/                # Volcado SQL inicial
├── models/                  # Funciones de acceso a datos
├── public/
│   ├── assets/              # CSS, JS, imágenes e iconos
│   └── uploads/             # Portadas subidas por los usuarios
├── views/
│   ├── auth/                # Login y registro
│   ├── layout/              # Cabecera, head y footer
│   ├── pages/               # Páginas principales
│   └── partials/            # Tarjetas, formularios y paginación
├── vendor/                  # Dependencias de Composer
└── index.php                # Front controller y enrutador
```

La arquitectura sigue un patrón MVC simplificado:

- Los **modelos** contienen funciones procedurales de acceso a datos con PDO.
- Los **controladores** procesan las peticiones, validan la entrada y preparan los datos.
- Las **vistas** presentan la información y no realizan consultas directas a la base de datos.
- Los componentes reutilizables residen en `views/partials/`.

## Notas de desarrollo

- No hay paso de compilación para el frontend: Tailwind se carga mediante CDN.
- Las portadas generadas por la aplicación se guardan en `public/uploads/` con nombres aleatorios.
- En BD, `cover_image` guarda rutas relativas a `public/`, por ejemplo `uploads/cab975...jpg`.
- Para comprobar la sintaxis de un archivo PHP puede utilizarse:

```powershell
php -l controllers\explorar.php
php -l models\books.model.php
```

## Roadmap

### Siguiente fase — autenticación y cuenta

- [ ] OAuth 2.0 con HybridAuth para GitHub o Google.
- [ ] Scripts independientes por proveedor dentro de `controllers/oauth/`.
- [ ] Configuración de proveedores mediante variables de entorno.
- [ ] Callback URL exacta configurada en cada proveedor.
- [ ] Funciones comunes para obtener el proveedor social, crear usuarios sociales y gestionar el inicio de sesión.
- [ ] Permitir contraseñas nulas únicamente para cuentas sociales.
- [ ] Bloquear el inicio con contraseña en cuentas sociales y mostrar el proveedor correspondiente.
- [ ] Preparar la recuperación de contraseña para respetar el tipo de cuenta.
- [ ] “Remember me” con tokens hasheados en una tabla `remember_tokens`.
- [ ] Revocación de tokens al cerrar sesión, cambiar la contraseña, bloquear o eliminar una cuenta.
- [ ] reCAPTCHA v2 tras tres intentos fallidos de inicio de sesión.
- [ ] Recuperación y cambio de contraseña.

### Panel de usuario y administración

- [ ] Panel de perfil con la sección “Mis publicaciones”.
- [ ] Gestión centralizada de los libros creados por cada usuario.
- [ ] Visualización u ocultación de “Cambiar contraseña” según `social_provider`.
- [ ] Gestión de géneros reservada a administradores.
- [ ] Panel de administración de usuarios.
- [ ] Endpoints JSON protegidos en servidor para listar y eliminar usuarios.
- [ ] Impedir la eliminación accidental de cuentas administradoras.
- [ ] Borrado de cuenta o baja de usuario.

### Descubrimiento y seguridad

- [ ] Buscador funcional desde la cabecera mediante GET y búsqueda `LIKE`.
- [ ] Resultados y paginación conservando el término buscado.
- [ ] Favoritos de usuario.
- [ ] Tokens CSRF en todos los formularios que modifican datos.
- [ ] Revisión de cabeceras de seguridad y despliegue mediante HTTPS.
- [ ] Posible retorno futuro a múltiples géneros por libro mediante una relación N:M.

## Limitaciones conocidas

- El buscador de la cabecera todavía no está conectado con el catálogo.
- El enlace de favoritos todavía no tiene página funcional.
- La recuperación de contraseña todavía no está implementada.
- El botón social visible en el login todavía no realiza autenticación OAuth.
- La primera entrega no incluye todavía tokens CSRF.
- No existen todavía pruebas automatizadas.

## Licencia

Proyecto académico. No se ha definido una licencia pública de reutilización.