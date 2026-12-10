<?php

require_once "../../includes/sesion.php";

// Sesión: solo un donante con sesión iniciada puede eliminar
$usuario = usuarioActual();

if ($usuario == null || $usuario['rol'] != "donante") {
    header("Location: ../../pages/login.php");
    exit();
}

// Datos: el id llega del formulario de confirmación
$id = $_POST['id'];

// Eliminar: primero se revisa que sea del donante y que siga Disponible (y se lee su foto)
$stmt = $conexion->prepare("SELECT id, fotografia FROM donaciones WHERE id = ? AND donante_id = ? AND estado = 'Disponible'");
$stmt->bind_param("ii", $id, $usuario['id']);
$stmt->execute();
$existe = $stmt->get_result()->fetch_assoc();

if ($existe == null) {
    header("Location: ../../pages/donaciones.php?error=noeliminable");
    exit();
}

// Borrar: se elimina la donación de la base de datos
$stmt = $conexion->prepare("DELETE FROM donaciones WHERE id = ? AND donante_id = ?");
$stmt->bind_param("ii", $id, $usuario['id']);
$stmt->execute();

// Fotografía: si tenía una y el archivo existe, se borra de uploads/
if ($existe['fotografia'] != "" && file_exists("../../" . $existe['fotografia'])) {
    unlink("../../" . $existe['fotografia']);
}

header("Location: ../../pages/donaciones.php?ok=eliminada");
exit();