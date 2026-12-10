<?php

// Encabezado común (menú según el rol). Variables que define cada página antes de incluirlo:
//   $titulo  = título de la pestaña
//   $raiz    = "../" si la página está en pages/, "" si está en la raíz
//   $css     = hojas de estilo extra, ej. array("catalogo.css")
//   $activo  = opción del menú que se resalta (catalogo, donaciones, recibidas, solicitudes)
//   $menuSimple = (opcional) texto HTML que reemplaza al menú; lo usan login y registro

require_once __DIR__ . "/sesion.php";

$usuario = usuarioActual();

if (!isset($raiz)) { $raiz = "../"; }
if (!isset($css)) { $css = array(); }
if (!isset($activo)) { $activo = ""; }

$subtitulo = "Bienes de Primera Necesidad";
if ($usuario != null && $usuario['rol'] == "donante") {
    $subtitulo = "Panel del Donante";
} else if ($usuario != null && $usuario['rol'] == "organizacion") {
    $subtitulo = "Panel de la Organización";
}

function claseMenu($nombre, $activo) {
    return ($nombre == $activo) ? ' class="menu-activo"' : '';
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($titulo); ?> | Donación Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $raiz; ?>css/styles.css">
    <?php foreach ($css as $hoja) { ?>
    <link rel="stylesheet" href="<?php echo $raiz . "css/" . $hoja; ?>">
    <?php } ?>
</head>

<body>

    
    <header class="encabezado">
        <div class="container encabezado-contenido">
            <a href="<?php echo $raiz; ?>index.php" class="logo">
                <span>
                    <span class="logo-titulo">Donación Digital</span>
                    <span class="logo-subtitulo"><?php echo $subtitulo; ?></span>
                </span>
            </a>

            <?php if (isset($menuSimple)) { ?>
            <p class="mb-0 texto-secundario"><?php echo $menuSimple; ?></p>
            <?php } else { ?>
            <nav>
                <ul class="menu">
                    <li><a href="<?php echo $raiz; ?>pages/catalogo.php"<?php echo claseMenu("catalogo", $activo); ?>>Catálogo</a></li>

                    <?php if ($usuario != null && $usuario['rol'] == "donante") { ?>
                        <li><a href="<?php echo $raiz; ?>pages/donaciones.php"<?php echo claseMenu("donaciones", $activo); ?>>Mis donaciones</a></li>
                        <li><a href="<?php echo $raiz; ?>pages/solicitudes-recibidas.php"<?php echo claseMenu("recibidas", $activo); ?>>Solicitudes recibidas</a></li>
                    <?php } ?>

                    <?php if ($usuario != null && $usuario['rol'] == "organizacion") { ?>
                        <li><a href="<?php echo $raiz; ?>pages/mis-solicitudes.php"<?php echo claseMenu("solicitudes", $activo); ?>>Mis solicitudes</a></li>
                    <?php } ?>

                    <?php if ($usuario != null && $usuario['rol'] == "administrador") { ?>
                        <li><a href="<?php echo $raiz; ?>pages/admin.php">Panel de administración</a></li>
                    <?php } ?>

                    <?php if ($usuario == null) { ?>
                        <li><a href="<?php echo $raiz; ?>pages/login.php" class="btn btn-donacion-borde btn-sm">Iniciar Sesión</a></li>
                        <li><a href="<?php echo $raiz; ?>pages/registro.php" class="btn btn-donacion btn-sm">Registrarse</a></li>
                    <?php } else { ?>
                        <li class="d-flex align-items-center gap-2">
                            <span class="logo-icono"><?php echo e(mb_strtoupper(mb_substr($usuario['nombre'], 0, 1))); ?></span>
                            <span>
                                <span class="logo-titulo"><?php echo e($usuario['nombre']); ?></span>
                                <span class="logo-subtitulo"><?php echo nombreDelRol($usuario['rol']); ?></span>
                            </span>
                        </li>
                        <li><a href="<?php echo $raiz; ?>php/auth/logout.php" class="btn btn-donacion-borde btn-sm">Cerrar sesión</a></li>
                    <?php } ?>
                </ul>
            </nav>
            <?php } ?>
        </div>
    </header>