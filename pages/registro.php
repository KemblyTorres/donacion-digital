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

$viejo = array("tipo" => "", "nombre" => "", "correo" => "", "telefono" => "", "id_organizacion" => "", "representante" => "");
if (isset($_SESSION['datos_registro'])) {
    $viejo = $_SESSION['datos_registro'];
    unset($_SESSION['datos_registro']);
}

$titulo = "Registro";
$raiz = "../";
$css = array("auth.css");
$menuSimple = '¿Ya tienes cuenta? <a href="login.php">Iniciar Sesión</a>';
$scripts = array("auth.js");

include __DIR__ . "/../includes/header.php";

?>

    <main class="container py-5">
        <div class="contenedor-auth">

            <div class="text-center mb-4">
                <h1 class="titulo-auth">Crea tu cuenta</h1>
                <p class="texto-secundario">Elige tu tipo de usuario y completa la información requerida.</p>
            </div>

       
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <div class="tipo-usuario" id="tipo-donante" onclick="elegirTipo('donante')">
                        <h3>Donante</h3>
                        <p>Publica donaciones y gestiona solicitudes.</p>
                    </div>
                </div>

                <div class="col-6">
                    <div class="tipo-usuario" id="tipo-organizacion" onclick="elegirTipo('organizacion')">
                        <h3>Organización Social</h3>
                        <p>Solicita donaciones y gestiona familias beneficiarias.</p>
                    </div>
                </div>
            </div>

            <p class="text-center texto-secundario small" id="mensaje-tipo">
                Selecciona un tipo de usuario para continuar.
            </p>

      
            <div class="card card-formulario" id="formulario-registro" style="display: none;">
                <div class="card-body p-4">

        
                    <?php if ($mensaje) { ?>
                        <div id="alerta-registro" class="alert alert-<?php echo $mensaje['tipo']; ?>">
                            <?php echo htmlspecialchars($mensaje['texto']); ?>
                        </div>
                    <?php } else { ?>
                        <div id="alerta-registro" style="display: none;"></div>
                    <?php } ?>

                    <form id="form-registro" action="../php/auth/registrar.php" method="POST" novalidate>
                        <input type="hidden" name="tipo" id="tipo" value="">
                        <p class="titulo-seccion mb-3" id="titulo-seccion">Información del donante</p>

                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                <span id="texto-nombre">Nombre Completo</span> <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej. María González" value="<?php echo htmlspecialchars($viejo['nombre']); ?>">
                            <small class="mensaje-error" id="error-nombre"></small>
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="correo" name="correo" placeholder="correo@ejemplo.com" value="<?php echo htmlspecialchars($viejo['correo']); ?>">
                            <small class="mensaje-error" id="error-correo"></small>
                        </div>

                        <div class="mb-3">
                            <label for="clave" class="form-label">Contraseña <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="clave" name="clave" placeholder="Mínimo 8 caracteres">
                            <div class="form-text">La contraseña debe contener al menos 8 caracteres.</div>
                            <small class="mensaje-error" id="error-clave"></small>
                        </div>

                        <div class="mb-3">
                            <label for="confirmar" class="form-label">Confirmar Contraseña <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="confirmar" name="confirmar" placeholder="Repite tu contraseña">
                            <small class="mensaje-error" id="error-confirmar"></small>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Número de Teléfono <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Ej. +506 0000 0000" value="<?php echo htmlspecialchars($viejo['telefono']); ?>">
                            <small class="mensaje-error" id="error-telefono"></small>
                        </div>


                        <div id="datos-organizacion" style="display: none;">
                            <p class="titulo-seccion mt-4 mb-3">Datos de la organización</p>

                            <div class="mb-3">
                                <label for="id-organizacion" class="form-label">ID de la Organización <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="id-organizacion" name="id_organizacion" placeholder="Ej. 0-000-000000" value="<?php echo htmlspecialchars($viejo['id_organizacion']); ?>">
                                <small class="mensaje-error" id="error-id-organizacion"></small>
                            </div>

                            <div class="mb-3">
                                <label for="representante" class="form-label">Representante Autorizado <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="representante" name="representante" placeholder="Nombre del representante legal" value="<?php echo htmlspecialchars($viejo['representante']); ?>">
                                <small class="mensaje-error" id="error-representante"></small>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="../index.php" class="btn btn-donacion-borde w-50">Cancelar</a>
                            <button type="button" class="btn btn-donacion w-50" onclick="registrar()">Registrarse</button>
                        </div>

                        <p class="text-center texto-secundario small mt-3 mb-0">
                            Al registrarte, aceptas nuestra <a href="#">Política de Privacidad</a>
                            y los <a href="#">Términos y Condiciones</a>.
                        </p>
                    </form>

                </div>
            </div>

        </div>
    </main>

<?php if ($viejo['tipo'] == "donante" || $viejo['tipo'] == "organizacion") { ?>
    <script>
 
        window.onload = function () {
            elegirTipo("<?php echo $viejo['tipo']; ?>");
            document.getElementById("alerta-registro").style.display = "block";
        };
    </script>
<?php } ?>

<?php include __DIR__ . "/../includes/footer.php"; ?>