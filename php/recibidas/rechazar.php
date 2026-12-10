<?php

// Rechaza una solicitud. Si la donación ya no tiene solicitudes abiertas, vuelve a Disponible.

require_once("../../includes/sesion.php");

$usuario = requiereRolJSON(array("donante"));

$id = (int)($_POST['id'] ?? 0);

$stmt = $conexion->prepare("SELECT s.estado, s.donacion_id, d.donante_id, o.nombre AS organizacion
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

if ($solicitud['estado'] != "Pendiente") {
    responder(false, "Esta solicitud ya fue respondida.");
}

$donacionId = $solicitud['donacion_id'];

$conexion->begin_transaction();

$stmt = $conexion->prepare("UPDATE solicitudes SET estado = 'Rechazada' WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$stmt = $conexion->prepare("SELECT COUNT(*) AS abiertas FROM solicitudes
                            WHERE donacion_id = ? AND estado IN ('Pendiente', 'Aceptada')");
$stmt->bind_param("i", $donacionId);
$stmt->execute();
$abiertas = $stmt->get_result()->fetch_assoc()['abiertas'];

$texto = "Rechazó la solicitud de " . $solicitud['organizacion'] . ".";

if ($abiertas == 0) {
    $stmt = $conexion->prepare("UPDATE donaciones SET estado = 'Disponible' WHERE id = ?");
    $stmt->bind_param("i", $donacionId);
    $stmt->execute();

    $texto = $texto . " La donación vuelve a estar disponible en el catálogo.";
}

$conexion->commit();

$_SESSION['mensaje'] = array("tipo" => "success", "texto" => $texto);
responder(true, $texto);
