<?php

require_once("../../includes/sesion.php");

$tipo = $_POST['tipo'];
$nombre = trim($_POST['nombre']);
$correo = strtolower(trim($_POST['correo']));
$clave = $_POST['clave'];
$confirmar = $_POST['confirmar'];
$telefono = trim($_POST['telefono']);
$idOrganizacion = trim($_POST['id_organizacion']);
$representante = trim($_POST['representante']);


function volverConError($texto) {

    $_SESSION['mensaje'] = array("tipo" => "danger", "texto" => $texto);
    $_SESSION['datos_registro'] = array(
        "tipo" => $_POST['tipo'],
        "nombre" => $_POST['nombre'],
        "correo" => $_POST['correo'],
        "telefono" => $_POST['telefono'],
        "id_organizacion" => $_POST['id_organizacion'],
        "representante" => $_POST['representante']
    );

    header("Location: ../../pages/registro.php");
    exit();
}

if ($tipo != "donante" && $tipo != "organizacion") {
    volverConError("Seleccione un tipo de usuario.");
}

if ($nombre == "" || $correo == "" || $clave == "" || $telefono == "") {
    volverConError("Todos los campos son obligatorios.");
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    volverConError("Ingrese un correo electrónico válido.");
}

if (strlen($clave) < 8) {
    volverConError("La contraseña debe contener al menos 8 caracteres.");
}

if ($clave != $confirmar) {
    volverConError("Las contraseñas no coinciden.");
}

if (strlen($telefono) < 8 || strlen($telefono) > 20) {
    volverConError("Ingrese un número de teléfono válido.");
}

if ($tipo == "organizacion") {

    if (!preg_match('/^[0-9]-[0-9]{3}-[0-9]{6}$/', $idOrganizacion)) {
        volverConError("El formato del ID de la organización debe ser 0-000-000000.");
    }

    if ($representante == "") {
        volverConError("El representante autorizado es requerido.");
    }

} else {

    $idOrganizacion = null;
    $representante = null;
}


$hash = password_hash($clave, PASSWORD_DEFAULT);

try {

    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, correo, clave, telefono, rol, id_organizacion, representante)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $nombre, $correo, $hash, $telefono, $tipo, $idOrganizacion, $representante);
    $stmt->execute();

    unset($_SESSION['datos_registro']);
    $_SESSION['mensaje'] = array("tipo" => "success", "texto" => "Registro exitoso. Ya puede iniciar sesión.");
    header("Location: ../../pages/login.php");
    exit();

} catch (Exception $e) {

   
    if ($e->getCode() == 1062) {
        volverConError("Este correo ya se encuentra registrado.");
    }

    volverConError("Error: " . $e->getMessage());
}