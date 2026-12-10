<?php

require_once __DIR__ . "/../includes/sesion.php";

if (isset($_SESSION['usuario'])) {

    if ($_SESSION['usuario']['rol'] == "donante") {
        header("Location: donaciones.php");
    } else if ($_SESSION['usuario']['rol'] == "organizacion") {
        header("Location: catalogo.php");
    } else {
        header("Location: admin.php");
    }
    exit();
}

$mensaje = null;
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}

if ($mensaje == null && isset($_GET['aviso'])) {

    if ($_GET['aviso'] == "sesion") {
        $mensaje = array("tipo" => "warning", "texto" => "Debe iniciar sesión para ver esa página.");
    } else if ($_GET['aviso'] == "inactivo") {
        $mensaje = array("tipo" => "danger", "texto" => "Su cuenta fue desactivada por el administrador.");
    }
}

$titulo = "Iniciar sesión";
$raiz = "../";
$css = array("auth.css");
$menuSimple = '¿No tienes cuenta? <a href="registro.php">Registrarse</a>';
$scripts = array("auth.js");

include __DIR__ . "/../includes/header.php";

?>

    <main class="container py-5">
        <div class="contenedor-login">

            <div class="text-center mb-4">
                <h1 class="titulo-auth">Bienvenido de vuelta</h1>
                <p class="texto-secundario">Inicia sesión para continuar usando la plataforma de donaciones.</p>
            </div>

            <div class="card card-formulario">
                <div class="card-body p-4">

                    <?php if ($mensaje) { ?>
                        <div id="alerta-login" class="alert alert-<?php echo $mensaje['tipo']; ?>">
                            <?php echo htmlspecialchars($mensaje['texto']); ?>
                        </div>
                    <?php } else { ?>
                        <div id="alerta-login" style="display: none;"></div>
                    <?php } ?>

                    <form action="../php/auth/validar.php" method="POST" novalidate onsubmit="return validarLogin();">

                        <div class="mb-3">
                            <label for="login-correo" class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="login-correo" name="correo" placeholder="correo@ejemplo.com">
                            <small class="mensaje-error" id="error-login-correo"></small>
                        </div>

                        <div class="mb-3">
                            <label for="login-clave" class="form-label">Contraseña <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="login-clave" name="clave" placeholder="Tu contraseña">
                            <small class="mensaje-error" id="error-login-clave"></small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="recordarme" name="recordarme">
                                <label class="form-check-label" for="recordarme">Recordarme</label>
                            </div>
                            <a href="#" class="small" onclick="olvidoClave(); return false;">¿Olvidaste tu contraseña?</a>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="../index.php" class="btn btn-donacion-borde w-50">Cancelar</a>
                            <button type="submit" class="btn btn-donacion w-50" id="boton-login">Iniciar Sesión</button>
                        </div>

                    </form>

                    <hr class="my-3">

                    <p class="text-center small texto-secundario mb-0">
                        ¿No tienes cuenta? <a href="registro.php">Créala aquí</a>
                    </p>

                </div>
            </div>

            <p class="text-center mt-3"><a href="../index.php" class="small">‹ Volver al inicio</a></p>

            
            <div class="credenciales-prueba text-center">
                <strong>Credenciales de prueba:</strong><br>
                donante@demo.com / donor123<br>
                org@demo.com / org12345<br>
                admin@donacion.com / admin123
            </div>

        </div>
    </main>

<?php include __DIR__ . "/../includes/footer.php"; ?>