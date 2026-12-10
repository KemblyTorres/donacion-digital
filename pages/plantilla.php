<?php

// PLANTILLA para páginas nuevas. Copie este archivo y cambie lo que necesite.

require_once __DIR__ . "/../includes/sesion.php";

// Si la página es solo para ciertos roles, quite las // y escriba los roles permitidos:
// requiereRol(array("donante"));                  // solo donantes
// requiereRol(array("organizacion"));             // solo organizaciones
// requiereRol(array("administrador"));            // solo el administrador

$titulo = "Título de la página";          // texto de la pestaña del navegador
$raiz = "../";                            // las páginas dentro de pages/ siempre usan "../"
$css = array();                           // hojas de estilo extra, ej. array("catalogo.css")
$activo = "";                             // opción del menú a resaltar: catalogo, donaciones, recibidas o solicitudes
$scripts = array();                       // archivos de js/ que necesita la página, ej. array("catalogo.js")

include __DIR__ . "/../includes/header.php";

?>

    <!-- contenido de la página -->
    <main class="container py-5">

        <!-- AQUÍ VA EL CONTENIDO DE CADA PÁGINA -->

    </main>

<?php include __DIR__ . "/../includes/footer.php"; ?>