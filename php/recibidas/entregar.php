<?php

// Marca una donación como entregada. Solo se puede si tiene una solicitud aceptada.

require_once("../../includes/sesion.php");

$usuario = requiereRolJSON(array("donante"));

$id = (int)($_POST['id'] ?? 0);

$stmt = $conexion->prepare("SELECT titulo, donante_id, estado FROM donaciones WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$donacion = $stmt->get_result()->fetch_assoc();

if (!$donacion || $donacion['donante_id'] != $usuario['id']) {
    responder(false, "La donación no existe o no es suya.");
}

$stmt = $conexion->prepare("SELECT COUNT(*) AS aceptadas FROM solicitudes WHERE donacion_id = ? AND estado = 'Aceptada'");
$stmt->bind_param("i", $id);
$stmt->execute();
$aceptadas = $stmt->get_result()->fetch_assoc()['aceptadas'];

if ($donacion['estado'] != "Aceptada" || $aceptadas == 0) {
    responder(false, "Solo se puede marcar como entregada una donación con una solicitud aceptada.");
}

$stmt = $conexion->prepare("UPDATE donaciones SET estado = 'Entregada' WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$texto = "Entrega registrada. La donación " . $donacion['titulo'] . " quedó cerrada.";
$_SESSION['mensaje'] = array("tipo" => "success", "texto" => $texto);
responder(true, $texto);
