<?php

require_once("../../includes/sesion.php");

requiereRolJSON(array("administrador"));

$id = (int)($_POST['id'] ?? 0);

$stmt = $conexion->prepare("SELECT nombre FROM categorias WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$categoria = $stmt->get_result()->fetch_assoc();

if (!$categoria) {
    responder(false, "La categoría no existe.");
}

// una categoría con donaciones no se puede eliminar
$stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM donaciones WHERE categoria_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];

if ($total > 0) {
    responder(false, "No se puede eliminar " . $categoria['nombre'] . " porque tiene donaciones asociadas.");
}

$stmt = $conexion->prepare("DELETE FROM categorias WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$_SESSION['mensaje'] = array("tipo" => "success", "texto" => "La categoría " . $categoria['nombre'] . " se eliminó.");
responder(true, "Categoría eliminada.");
