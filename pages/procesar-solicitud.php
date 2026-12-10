<?php
// pages/procesar-solicitud.php
require_once __DIR__ . "/../includes/conexion.php";
require_once __DIR__ . "/../includes/sesion.php";

requiereRol(array("organizacion"));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: catalogo.php");
    exit();
}

$usuario = usuarioActual();
$id_organizacion = $usuario['id'];
$id_donacion     = isset($_POST['id_donacion']) ? intval($_POST['id_donacion']) : 0;
$motivo          = isset($_POST['motivo']) ? trim($_POST['motivo']) : '';
$telefono        = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';

if ($id_donacion <= 0 || strlen($motivo) < 20) {
    header("Location: detalle-donacion.php?id={$id_donacion}&error=" . urlencode("El motivo debe tener al menos 20 caracteres."));
    exit();
}


$conexion->begin_transaction();

try {
   
    $stmtDon = $conexion->prepare("SELECT estado FROM donaciones WHERE id = ? FOR UPDATE");
    $stmtDon->bind_param("i", $id_donacion);
    $stmtDon->execute();
    $donacion = $stmtDon->get_result()->fetch_assoc();
    $stmtDon->close();

    if (!$donacion || ($donacion['estado'] !== 'Disponible' && $donacion['estado'] !== 'Solicitada')) {
        throw new Exception("Esta donación ya no se encuentra disponible.");
    }

    
    $stmtCheck = $conexion->prepare("SELECT id FROM solicitudes WHERE donacion_id = ? AND organizacion_id = ?");
    $stmtCheck->bind_param("ii", $id_donacion, $id_organizacion);
    $stmtCheck->execute();
    if ($stmtCheck->get_result()->num_rows > 0) {
        $stmtCheck->close();
        throw new Exception("Ya has enviado una solicitud para este bien.");
    }
    $stmtCheck->close();

    
    $stmtIns = $conexion->prepare("INSERT INTO solicitudes (donacion_id, organizacion_id, motivo, telefono, estado) VALUES (?, ?, ?, ?, 'Pendiente')");
    $stmtIns->bind_param("iiss", $id_donacion, $id_organizacion, $motivo, $telefono);
    $stmtIns->execute();
    $stmtIns->close();

    
    $stmtUpd = $conexion->prepare("UPDATE donaciones SET estado = 'Solicitada' WHERE id = ?");
    $stmtUpd->bind_param("i", $id_donacion);
    $stmtUpd->execute();
    $stmtUpd->close();

    $conexion->commit();
    header("Location: mis-solicitudes.php?exito=1");
    exit();

} catch (Exception $e) {
    $conexion->rollback();
    header("Location: detalle-donacion.php?id={$id_donacion}&error=" . urlencode($e->getMessage()));
    exit();
}