<?php

// Activa o desactiva la cuenta de un donante u organización.

require_once("../../includes/sesion.php");

requiereRolJSON(array("administrador"));

$id = (int)($_POST['id'] ?? 0);

$stmt = $conexion->prepare("SELECT nombre, rol, estado FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if (!$usuario) {
    responder(false, "El usuario no existe.");
}

if ($usuario['rol'] == "administrador") {
    responder(false, "No se puede desactivar la cuenta del administrador.");
}

$nuevoEstado = "Activo";
if ($usuario['estado'] == "Activo") {
    $nuevoEstado = "Inactivo";
}

$stmt = $conexion->prepare("UPDATE usuarios SET estado = ? WHERE id = ?");
$stmt->bind_param("si", $nuevoEstado, $id);
$stmt->execute();

$texto = $usuario['nombre'] . " fue activado.";
if ($nuevoEstado == "Inactivo") {
    $texto = $usuario['nombre'] . " fue desactivado y ya no puede iniciar sesión.";
}

$_SESSION['mensaje'] = array("tipo" => "success", "texto" => $texto);
responder(true, $texto);
