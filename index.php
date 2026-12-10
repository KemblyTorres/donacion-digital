<?php


require_once __DIR__ . "/includes/sesion.php";

$usuario = null;
$panel = "";

if (isset($_SESSION['usuario'])) {

    $usuario = $_SESSION['usuario'];

    if ($usuario['rol'] == "donante") {
        $panel = "pages/donaciones.php";
    } else if ($usuario['rol'] == "organizacion") {
        $panel = "pages/catalogo.php";
    } else {
        $panel = "pages/admin.php";
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donación Digital - Plataforma de Donación de Bienes de Primera Necesidad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/inicio.css">
</head>

<body>

    <header class="encabezado">
        <div class="container encabezado-contenido">
            <a href="index.php" class="logo">
                <span>
                    <span class="logo-titulo">Donación Digital</span>
                    <span class="logo-subtitulo">Bienes de Primera Necesidad</span>
                </span>
            </a>

            <nav>
                <ul class="menu">
                    <li><a href="#beneficios">Beneficios</a></li>
                    <li><a href="#como-funciona">Cómo funciona</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                    <li><a href="pages/catalogo.php">Catálogo</a></li>
                    <?php if ($usuario == null) { ?>
                        <li><a href="pages/login.php" class="btn btn-donacion-borde btn-sm">Iniciar Sesión</a></li>
                        <li><a href="pages/registro.php" class="btn btn-donacion btn-sm">Registrarse</a></li>
                    <?php } else { ?>
                        <li><a href="<?php echo $panel; ?>" class="btn btn-donacion btn-sm">Ir a mi panel</a></li>
                        <li><a href="php/auth/logout.php" class="btn btn-donacion-borde btn-sm">Cerrar sesión</a></li>
                    <?php } ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>

        <section class="portada text-center">
            <div class="container">
                <h1 class="portada-titulo">
                    Juntos podemos transformar donaciones en
                    <span class="resaltado">oportunidades.</span>
                </h1>

                <p class="portada-texto texto-secundario">
                    Una plataforma digital segura que conecta a donantes con organizaciones
                    sociales verificadas para entregar bienes esenciales a familias vulnerables.
                </p>

                <div class="d-flex justify-content-center gap-2 mb-4">
                    <?php if ($usuario == null) { ?>
                        <a href="pages/registro.php" class="btn btn-donacion">Registrarse</a>
                        <a href="pages/login.php" class="btn btn-donacion-borde">Iniciar Sesión</a>
                    <?php } else { ?>
                        <a href="<?php echo $panel; ?>" class="btn btn-donacion">Ir a mi panel</a>
                    <?php } ?>
                </div>

                <div class="d-flex justify-content-center gap-5">
                    <div>
                        <span class="estadistica-numero">200+</span>
                        <span class="estadistica-texto">Organizaciones</span>
                    </div>
                    <div>
                        <span class="estadistica-numero">5,000+</span>
                        <span class="estadistica-texto">Familias</span>
                    </div>
                    <div>
                        <span class="estadistica-numero">98%</span>
                        <span class="estadistica-texto">Entregas</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="beneficios" class="py-5">
            <div class="container">
                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="card card-beneficio h-100">
                            <div class="card-body p-4">
                                <h3 class="titulo-item">Organizaciones Verificadas</h3>
                                <p class="texto-secundario small mb-0">
                                    Solo las organizaciones autorizadas gestionan las familias beneficiarias y reciben las donaciones.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-beneficio h-100">
                            <div class="card-body p-4">
                                <h3 class="titulo-item">Proceso Transparente</h3>
                                <p class="texto-secundario small mb-0">
                                    Rastrea cada donación desde su publicación hasta la entrega final en tiempo real.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-beneficio h-100">
                            <div class="card-body p-4">
                                <h3 class="titulo-item">Notificaciones Automáticas</h3>
                                <p class="texto-secundario small mb-0">
                                    Recibe actualizaciones en cada etapa del proceso de donación, sin tener que consultar manualmente.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="como-funciona" class="py-5 bg-white text-center">
            <div class="container">
                <h2>¿Cómo funciona?</h2>
                <p class="texto-secundario mb-5">Un proceso simple, seguro y totalmente trazable de principio a fin.</p>

                <div class="row g-4">

                    <div class="col-md-3">
                        <span class="paso-numero">Paso 01</span>
                        <h3 class="titulo-item">Regístrate</h3>
                        <p class="texto-secundario small">Crea tu cuenta como donante u organización social verificada.</p>
                    </div>

                    <div class="col-md-3">
                        <span class="paso-numero">Paso 02</span>
                        <h3 class="titulo-item">Publica o solicita</h3>
                        <p class="texto-secundario small">Publica una donación disponible o solicita bienes para tus familias.</p>
                    </div>

                    <div class="col-md-3">
                        <span class="paso-numero">Paso 03</span>
                        <h3 class="titulo-item">Gestiona solicitudes</h3>
                        <p class="texto-secundario small">Aprueba, rechaza y coordina las solicitudes recibidas desde la plataforma.</p>
                    </div>

                    <div class="col-md-3">
                        <span class="paso-numero">Paso 04</span>
                        <h3 class="titulo-item">Entrega donaciones</h3>
                        <p class="texto-secundario small">Concreta la entrega y registra el cierre del proceso para las familias.</p>
                    </div>

                </div>
            </div>
        </section>

        <section class="llamado-accion text-center">
            <div class="container">
                <h2>¿Listo para marcar la diferencia?</h2>
                <p>Únete a cientos de donantes y organizaciones que ya transforman vidas.</p>

                <div class="d-flex justify-content-center gap-2">
                    <?php if ($usuario == null) { ?>
                        <a href="pages/registro.php" class="btn btn-blanco">Registrarse</a>
                        <a href="pages/login.php" class="btn btn-blanco-borde">Iniciar Sesión</a>
                    <?php } else { ?>
                        <a href="<?php echo $panel; ?>" class="btn btn-blanco">Ir a mi panel</a>
                    <?php } ?>
                </div>
            </div>
        </section>

    </main>

    <footer class="footer mt-0" id="contacto">
        <div class="container">
            <div class="d-flex justify-content-between flex-wrap gap-3">

                <div>
                    <div class="logo">
                        <span>
                            <span class="logo-titulo">Donación Digital</span>
                            <span class="logo-subtitulo">Bienes de Primera Necesidad</span>
                        </span>
                    </div>
                    <p class="mt-3 mb-1">
                        Conectamos donantes con organizaciones verificadas para llevar bienes esenciales a familias que más lo necesitan.
                    </p>
                    <a href="mailto:contacto@donaciondigital.org">contacto@donaciondigital.org</a>
                </div>

                <div class="d-flex flex-column gap-1">
                    <a href="#">Política de Privacidad</a>
                    <a href="#">Términos y Condiciones</a>
                </div>

            </div>

            <p class="footer-copyright">
                © 2026 Plataforma Digital de Donación de Bienes de Primera Necesidad. Todos los derechos reservados.
            </p>
        </div>
    </footer>

</body>

</html>