<?php

// Acepta una solicitud: las demás pendientes de esa donación quedan rechazadas.

require_once("../../includes/sesion.php");

$usuario = requiereRolJSON(array("donante"));

$id = (int)($_POST['id'] ?? 0);

$stmt = $conexion->prepare("SELECT s.estado, s.donacion_id, d.donante_id, d.estado AS estado_donacion, o.nombre AS organizacion
                            FROM solicitudes s
                            JOIN donaciones d ON d.id = s.donacion_id
                            JOIN usuarios o ON o.id = s.organizacion_id
                            WHERE s.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$solicitud = $stmt->get_result()->fetch_assoc();

if (!$solicitud || $solicitud['donante_id'] != $usuario['id']) {
    responder(false, "La solicitud no existe o no pertenece a una de sus donaciones.");
}

if ($solicitud['estado'] != "Pendiente" || $solicitud['estado_donacion'] != "Solicitada") {
    responder(false, "Esta solicitud ya fue respondida.");
}

$donacionId = $solicitud['donacion_id'];

// los tres cambios se guardan juntos o no se guarda ninguno
$conexion->begin_transaction();

$stmt = $conexion->prepare("UPDATE solicitudes SET estado = 'Aceptada' WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$stmt = $conexion->prepare("UPDATE solicitudes SET estado = 'Rechazada' WHERE donacion_id = ? AND id <> ? AND estado = 'Pendiente'");
$stmt->bind_param("ii", $donacionId, $id);
$stmt->execute();

$stmt = $conexion->prepare("UPDATE donaciones SET estado = 'Aceptada' WHERE id = ?");
$stmt->bind_param("i", $donacionId);
$stmt->execute();

$conexion->commit();

$texto = "Aceptó la solicitud de " . $solicitud['organizacion'] . ". Coordine la entrega y luego márquela como entregada.";
$_SESSION['mensaje'] = array("tipo" => "success", "texto" => $texto);
responder(true, $texto);
