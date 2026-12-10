<?php

// Sesiones, roles y funciones compartidas por todo el sistema.
// Cada página o archivo PHP que necesite saber quién inició sesión incluye este archivo.

session_start();

require_once __DIR__ . "/conexion.php";

define("PROVINCIAS", array("San José", "Alajuela", "Cartago", "Heredia", "Guanacaste", "Puntarenas", "Limón"));
define("ESTADOS_BIEN", array("Nuevo", "Usado en buen estado", "Usado con detalles"));


function usuarioActual() {
    if (isset($_SESSION['usuario'])) {
        return $_SESSION['usuario'];
    }
    return null;
}


function panelDelRol($rol) {

    if ($rol == "donante") {
        return "donaciones.php";
    } else if ($rol == "organizacion") {
        return "catalogo.php";
    }

    return "admin.php";
}

function nombreDelRol($rol) {

    if ($rol == "donante") {
        return "Donante";
    } else if ($rol == "organizacion") {
        return "Organización";
    }

    return "Administrador";
}


function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}


function cuentaActiva($idUsuario) {
    global $conexion;

    $stmt = $conexion->prepare("SELECT estado FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $idUsuario);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();

    return ($fila && $fila['estado'] == "Activo");
}

function requiereRol($roles) {

    $usuario = usuarioActual();

    if ($usuario == null) {
        header("Location: login.php?aviso=sesion");
        exit();
    }

    if (!cuentaActiva($usuario['id'])) {
        session_destroy();
        header("Location: login.php?aviso=inactivo");
        exit();
    }

    if (!in_array($usuario['rol'], $roles)) {
        header("Location: " . panelDelRol($usuario['rol']));
        exit();
    }
}

function responder($ok, $mensaje, $extra = array()) {

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(array("ok" => $ok, "mensaje" => $mensaje), $extra));
    exit();
}

function requiereRolJSON($roles) {

    $usuario = usuarioActual();

    if ($usuario == null) {
        responder(false, "Debe iniciar sesión para realizar esta acción.", array("sesion" => false));
    }

    if (!cuentaActiva($usuario['id'])) {
        session_destroy();
        responder(false, "Su cuenta está desactivada.", array("sesion" => false));
    }

    if (!in_array($usuario['rol'], $roles)) {
        responder(false, "No tiene permiso para realizar esta acción.");
    }

    return $usuario;
}