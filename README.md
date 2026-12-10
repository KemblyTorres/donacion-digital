# Donación Digital

Plataforma de Donación de Bienes de Primera Necesidad para comunidades vulnerables.

Repositorio: https://github.com/KemblyTorres/donacion-digital

## Entrega final

Aplicación web cliente-servidor desarrollada con HTML5, CSS3, JavaScript, Bootstrap 5.3, PHP y MySQL
(consultas con `mysqli` y sentencias preparadas). Tiene tres roles: donante, organización y administrador.

## Cómo ejecutarlo

Requisitos:

- XAMPP (servidor web Apache y PHP).
- MySQL Server (se administra desde MySQL Workbench).
- Conexión a internet, porque Bootstrap se carga desde su CDN.

Pasos:

1. Copiar la carpeta `donacion-digital` dentro de `C:\xampp\htdocs\`. Debe quedar
   `C:\xampp\htdocs\donacion-digital\index.php`.
2. Crear la base de datos: abrir `sql/donacion_digital.sql` en MySQL Workbench y ejecutarlo completo
   (el rayo). Crea la base `donacion_digital`, las tablas y los datos de prueba. Si se vuelve a
   ejecutar, la demostración vuelve a su estado inicial.
3. Configurar la conexión. Por defecto se usa el usuario `root`, sin contraseña y el puerto 3306
   (ver `includes/conexion.php`). Si en su computadora son distintos, copiar
   `includes/config.local.example.php` como `includes/config.local.php` y cambiar ahí la contraseña
   (`$claveBD`) o el puerto (`$puerto`). Ese archivo está en `.gitignore`, por lo que cada integrante
   tiene su propia configuración y no se sube al repositorio.
4. Iniciar **Apache** desde el panel de control de XAMPP.
5. Abrir `http://localhost/donacion-digital/` en el navegador.

Usuarios de prueba (todos vienen en el script `sql/donacion_digital.sql`):

| Nombre | Rol | Correo | Contraseña | Estado |
|---|---|---|---|---|
| María González | Donante | `donante@demo.com` | `donor123` | Activo |
| Carlos Méndez | Donante | `carlos@demo.com` | `donor123` | Activo |
| Ana Rodríguez | Donante | `ana@demo.com` | `donor123` | Activo |
| Roberto Torres | Donante | `roberto@demo.com` | `donor123` | Inactivo |
| Fundación Esperanza | Organización | `org@demo.com` | `org12345` | Activo |
| Banco de Alimentos | Organización | `banco@demo.com` | `org12345` | Activo |
| Hogar San Martín | Organización | `hogar@demo.com` | `org12345` | Inactivo |
| Administrador | Administrador | `admin@donacion.com` | `admin123` | Activo |

Las cuentas en estado Inactivo no pueden iniciar sesión.

Recorrido sugerido para probar el flujo completo:

1. Iniciar sesión como donante y publicar una donación en Mis donaciones.
2. Iniciar sesión como organización, buscarla en el Catálogo, abrir el detalle y solicitarla.
   La solicitud aparece en Mis solicitudes como Pendiente y la donación queda con la etiqueta "Con
   solicitudes". Otra organización (por ejemplo `banco@demo.com`) también puede solicitarla.
3. Iniciar sesión como donante, ir a Solicitudes recibidas, aceptar una de las solicitudes (las demás
   quedan rechazadas) y marcarla como entregada. Si se rechazan todas, la donación vuelve a estar
   disponible.
4. Iniciar sesión como administrador para ver el resumen, desactivar usuarios y gestionar categorías.
   Un usuario desactivado ya no puede iniciar sesión.

## Reglas principales

- El acceso a cada página y a cada acción se valida en el servidor según el rol de la sesión.
- Las contraseñas se guardan con `password_hash()` y se verifican con `password_verify()`.
- Después de 3 intentos fallidos de inicio de sesión, la cuenta se bloquea 15 minutos.
- Al recibir la primera solicitud, la donación pasa a **Solicitada**, pero sigue en el catálogo (con la
  etiqueta "Con solicitudes") para que otras organizaciones también puedan pedirla. Una organización
  no puede solicitar dos veces la misma donación.
- Al aceptar una solicitud, la donación pasa a **Aceptada** y sale del catálogo; las demás solicitudes
  pendientes de esa donación quedan rechazadas. Si se rechazan todas, la donación vuelve a **Disponible**.
- El catálogo se filtra por palabra clave, categoría y provincia sin recargar la página (`fetch`).

## Estructura

- `index.php`: página de inicio
- `includes/`: conexión a la base de datos, sesión y roles, encabezado y pie de página comunes
- `css/`: hojas de estilo (`styles.css` global y una por módulo)
- `js/`: scripts (`util.js` común y uno por módulo)
- `pages/`: páginas del sistema
- `php/`: procesos del servidor, separados por módulo (`auth/`, `donaciones/`, `recibidas/`, `admin/`)
- `sql/`: script de la base de datos con los datos de prueba
- `uploads/`: fotografías de las donaciones publicadas

`pages/plantilla.php` es la plantilla base (encabezado y pie de página) que usó el grupo para crear
cada página.

## Base de datos

Base `donacion_digital`, con cuatro tablas:

- `usuarios`: donantes, organizaciones y administrador (rol, estado e intentos de inicio de sesión).
- `categorias`: categorías de los bienes.
- `donaciones`: bienes publicados por los donantes (pertenecen a un usuario y a una categoría).
- `solicitudes`: peticiones de las organizaciones sobre una donación. Una organización solo puede
  solicitar una vez la misma donación.

El diagrama relacional está en el documento IEEE de la entrega (Fig. 2).

## Integrantes y reparto

Grupo 3, SC-502 Ambiente Web Cliente/Servidor, Universidad Fidélitas.

- Integrante 1, Kembly Torres Ureña (ktorres30303@ufide.ac.cr): base común (base de datos, `includes/`, plantilla), inicio, registro, inicio y cierre de sesión (`index.php`, `registro.php`, `login.php`, `php/auth/`, `auth.css`, `auth.js`, `util.js`)
- Integrante 2, Oscar Antonio Hernández Alfaro (ohernandez50579@ufide.ac.cr): publicación y gestión de donaciones propias (`donaciones.php`, `php/donaciones/`, `donaciones.css`, `donaciones.js`)
- Integrante 3, Jorge Andrés Blanco Mora (jblanco80292@ufide.ac.cr): catálogo, detalle, solicitud y mis solicitudes (`catalogo.php`, `buscar-donaciones.php`, `detalle-donacion.php`, `procesar-solicitud.php`, `mis-solicitudes.php`, `catalogo.css`, `catalogo.js`)
- Integrante 4, Nicolás González Alfaro (ngonzalez50448@ufide.ac.cr): solicitudes recibidas por el donante y panel de administración (`solicitudes-recibidas.php`, `admin.php`, `php/admin/`, `php/recibidas/`, `admin.css`, `admin.js`, `recibidas.js`)

## Mapa del sitio

| Módulo | Páginas |
|---|---|
| Inicio | `index.php` |
| Acceso | `registro.php`, `login.php` |
| Donaciones | `catalogo.php` (búsqueda y filtros), `detalle-donacion.php` (detalle y solicitud) |
| Panel del donante | `donaciones.php` (publicar y mis donaciones), `solicitudes-recibidas.php` |
| Panel de la organización | `mis-solicitudes.php` |
| Administrador | `admin.php` (usuarios, categorías, donaciones y solicitudes) |

## Referencias

- The PHP Group. (s.f.). *PHP Manual*. https://www.php.net/manual/es/
- Oracle. (s.f.). *MySQL 8.0 Reference Manual*. https://dev.mysql.com/doc/refman/8.0/en/
- Bootstrap. (s.f.). *Bootstrap v5.3*. https://getbootstrap.com/docs/5.3/
- Bootstrap. (s.f.). *Modal*. Bootstrap v5.3. https://getbootstrap.com/docs/5.3/components/modal/
- Mozilla. (s.f.). *MDN Web Docs*. https://developer.mozilla.org/es/
- Apache Friends. (s.f.). *XAMPP*. https://www.apachefriends.org/
