<?php


require_once("../../includes/sesion.php");

$correo = strtolower(trim($_POST['correo']));
$clave = $_POST['clave'];

$mensajeError = "El correo electrónico o la contraseña son incorrectos.";
$mensajeBloqueo = "Tu cuenta ha sido bloqueada temporalmente durante 15 minutos debido a múltiples intentos de inicio de sesión fallidos.";


$stmt = $conexion->prepare("SELECT id, nombre, correo, clave, rol, estado, intentos_fallidos,
                                   (bloqueado_hasta IS NOT NULL AND bloqueado_hasta > NOW()) AS bloqueada
                            FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {

    $_SESSION['mensaje'] = array("tipo" => "danger", "texto" => $mensajeError);
    header("Location: ../../pages/login.php");
    exit();
}

$usuario = $resultado->fetch_assoc();

if ($usuario['bloqueada'] == 1) {

    $_SESSION['mensaje'] = array("tipo" => "warning", "texto" => $mensajeBloqueo);
    header("Location: ../../pages/login.php");
    exit();
}

if (!password_verify($clave, $usuario['clave'])) {

    $intentos = $usuario['intentos_fallidos'] + 1;

    if ($intentos >= 3) {

        $stmt = $conexion->prepare("UPDATE usuarios SET intentos_fallidos = 0,
                                    bloqueado_hasta = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE id = ?");
        $stmt->bind_param("i", $usuario['id']);
        $stmt->execute();

        $_SESSION['mensaje'] = array("tipo" => "warning", "texto" => $mensajeBloqueo);

    } else {

        $stmt = $conexion->prepare("UPDATE usuarios SET intentos_fallidos = ? WHERE id = ?");
        $stmt->bind_param("ii", $intentos, $usuario['id']);
        $stmt->execute();

        $_SESSION['mensaje'] = array("tipo" => "danger",
            "texto" => $mensajeError . " Intentos fallidos: " . $intentos . "/3. Tras 3 intentos la cuenta se bloqueará.");
    }

    header("Location: ../../pages/login.php");
    exit();
}


if ($usuario['estado'] != "Activo") {

    $_SESSION['mensaje'] = array("tipo" => "danger",
        "texto" => "Su cuenta se encuentra desactivada. Comuníquese con el administrador de la plataforma.");
    header("Location: ../../pages/login.php");
    exit();
}

$stmt = $conexion->prepare("UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?");
$stmt->bind_param("i", $usuario['id']);
$stmt->execute();

$_SESSION['usuario'] = array(
    "id" => $usuario['id'],
    "nombre" => $usuario['nombre'],
    "correo" => $usuario['correo'],
    "rol" => $usuario['rol']
);

if (isset($_POST['recordarme'])) {
    setcookie(session_name(), session_id(), time() + 60 * 60 * 24 * 7, "/");
}

if ($usuario['rol'] == "donante") {
    header("Location: ../../pages/donaciones.php");
} else if ($usuario['rol'] == "organizacion") {
    header("Location: ../../pages/catalogo.php");
} else {
    header("Location: ../../pages/admin.php");
}
exit();