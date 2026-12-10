# Donación Digital

Plataforma de Donación de Bienes de Primera Necesidad para comunidades vulnerables.

Repositorio: https://github.com/KemblyTorres/donacion-digital

## Avance 2 (frontend)

Desarrollado con HTML5, CSS3, JavaScript y Bootstrap 5.3. PHP y MySQL quedan para el Avance 3.

## Cómo ejecutarlo

Requisitos: XAMPP (solo Apache, no se usa MySQL en este avance) y conexión a internet, porque
Bootstrap se carga desde su CDN y las donaciones de ejemplo usan fotos en línea.

1. Copiar la carpeta `donacion-digital` dentro de `C:\xampp\htdocs\`. En el ZIP de la entrega
   está en `codigo/donacion-digital`; debe quedar `C:\xampp\htdocs\donacion-digital\index.html`.
2. Iniciar Apache desde el panel de control de XAMPP.
3. Abrir `http://localhost/donacion-digital/` en el navegador.

Sin XAMPP también se puede abrir `index.html` con doble clic en Chrome o Edge. En Firefox no se
recomienda, porque cada página abierta como archivo guarda sus datos por separado.

Credenciales de prueba:

- Donante: `donante@demo.com` / `donor123`
- Organización: `org@demo.com` / `org12345`
- Administrador: `admin@donacion.com` / `admin123`

Recorrido sugerido para probar el flujo completo:

1. Iniciar sesión como donante y publicar una donación en Mis donaciones.
2. Iniciar sesión como organización, buscarla en el Catálogo, abrir el detalle y solicitarla.
   La solicitud aparece en Mis Solicitudes como Pendiente.
3. Iniciar sesión como donante, ir a Solicitudes recibidas, aceptarla y marcarla como entregada.
4. Iniciar sesión como administrador para ver el resumen, desactivar usuarios y gestionar categorías.
   Un usuario desactivado ya no puede iniciar sesión.

## Estructura

- `index.html`: página de inicio
- `css/`: hojas de estilo (`styles.css` global y una por integrante)
- `js/`: scripts (uno por integrante)
- `pages/`: páginas del sistema

`pages/plantilla.html` es la plantilla base (encabezado y pie de página) que usó el grupo para crear cada página.

## Integrantes y reparto

Grupo 3, SC-502 Ambiente Web Cliente/Servidor, Universidad Fidélitas.

- Integrante 1, Kembly Torres Ureña (ktorres30303@ufide.ac.cr): inicio, registro e inicio de sesión (`index.html`, `registro.html`, `login.html`, `auth.css`, `auth.js`)
- Integrante 2, Oscar Antonio Hernández Alfaro (ohernandez50579@ufide.ac.cr): publicación y gestión de donaciones propias (`donaciones.html`, `donaciones.css`, `donaciones.js`)
- Integrante 3, Jorge Andrés Blanco Mora (jblanco80292@ufide.ac.cr): catálogo, detalle, solicitud, mis solicitudes y perfil de la organización (`catalogo.html`, `detalle-donacion.html`, `mis-solicitudes.html`, `perfil-organizacion.html`, `catalogo.css`, `catalogo.js`)
- Integrante 4, Nicolás González Alfaro (ngonzalez50448@ufide.ac.cr): solicitudes recibidas por el donante, panel de administración y diagrama relacional (`solicitudes-recibidas.php`, `admin.php`, `php/admin/`, `php/recibidas/`, `admin.css`, `admin.js`, `recibidas.js`)

## Mapa del sitio

| Módulo | Páginas |
|---|---|
| Inicio | `index.html` |
| Acceso | `registro.html`, `login.html` |
| Donaciones | `catalogo.html` (búsqueda y filtros), `detalle-donacion.html` (detalle y solicitud) |
| Panel del donante | `donaciones.html` (publicar y mis donaciones), `solicitudes-recibidas.php` |
| Panel de la organización | `mis-solicitudes.html`, `perfil-organizacion.html` |
| Administrador | `admin.php` (usuarios, categorías, donaciones y solicitudes) |

El diagrama relacional de tablas está en el documento IEEE del avance (Fig. 2).

## Almacenamiento temporal (localStorage)

En el Avance 2 todavía no se cuenta con base de datos, por lo que se utilizó `localStorage`
para que las páginas del sistema compartan información entre sí:

- `donaciones_app`: donaciones publicadas por los donantes (Integrante 2), mostradas en el
  catálogo (Integrante 3) y en el panel de administración (Integrante 4).
- `solicitudes_app`: solicitudes realizadas por las organizaciones (Integrante 3), que el donante
  acepta, rechaza o marca como entregadas (Integrante 4).
- `usuarios_app` y `categorias_app`: usuarios y categorías que gestiona el administrador.
- `donacion_seleccionada`: donación que se abre en la página de detalle.

Se eligió `localStorage` porque viene incluido en el navegador (no requiere instalar nada),
los datos se mantienen al recargar la página y todas las páginas del proyecto abiertas desde
el mismo servidor local comparten la misma información. Como `localStorage` solo guarda texto,
los arreglos se convierten con `JSON.stringify()` al guardar y con `JSON.parse()` al leer.

Es una solución temporal: en el Avance 3 será reemplazada por una base de datos MySQL con PHP.

Para volver a los datos de prueba se borra el almacenamiento del sitio desde las herramientas
del navegador (F12, Aplicación, Almacenamiento local).

## Referencias

- MDN Web Docs. (2024, 28 de julio). *Usando la API de almacenamiento web*. https://developer.mozilla.org/es/docs/Web/API/API_de_almacenamiento_web/Usando_la_API_de_almacenamiento_web
- W3Schools. (s.f.). *HTML Web Storage API*. https://www.w3schools.com/html/html5_webstorage.asp
- W3Schools. (s.f.). *JavaScript Web Storage API*. https://www.w3schools.com/js/js_api_web_storage.asp
- W3Schools. (s.f.). *JSON.stringify()*. https://www.w3schools.com/js/js_json_stringify.asp
- W3Schools. (s.f.). *JavaScript JSON*. https://www.w3schools.com/js/js_json.asp
- Bootstrap. (s.f.). *Modal*. Bootstrap v5.3. https://getbootstrap.com/docs/5.3/components/modal/
