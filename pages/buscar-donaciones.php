<?php
// pages/buscar-donaciones.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . "/../includes/conexion.php";

$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';
$provincia = isset($_GET['provincia']) ? trim($_GET['provincia']) : '';


$sql = "SELECT d.id, d.titulo, d.descripcion, d.cantidad, 
               d.estado_bien, d.provincia, d.fotografia, 
               d.estado, c.nombre AS categoria, u.nombre AS donante
        FROM donaciones d
        INNER JOIN categorias c ON d.categoria_id = c.id
        INNER JOIN usuarios u ON d.donante_id = u.id
        WHERE d.estado IN ('Disponible', 'Solicitada')";

$tipos = "";
$valores = [];

if ($busqueda !== '') {
    $sql .= " AND (d.titulo LIKE ? OR d.descripcion LIKE ?)";
    $tipos .= "ss";
    $param = "%" . $busqueda . "%";
    $valores[] = $param;
    $valores[] = $param;
}
if ($categoria !== '') {
    $sql .= " AND c.nombre = ?";
    $tipos .= "s";
    $valores[] = $categoria;
}
if ($provincia !== '') {
    $sql .= " AND d.provincia = ?";
    $tipos .= "s";
    $valores[] = $provincia;
}

$sql .= " ORDER BY d.id DESC";

$stmt = $conexion->prepare($sql);

if (!empty($tipos)) {
    $stmt->bind_param($tipos, ...$valores);
}

$stmt->execute();
$res = $stmt->get_result();

$donaciones = [];
while ($fila = $res->fetch_assoc()) {
    $donaciones[] = $fila;
}

echo json_encode($donaciones);
$stmt->close();