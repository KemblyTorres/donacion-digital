<?php

require_once("../../includes/sesion.php");

requiereRolJSON(array("administrador"));

$nombre = trim($_POST['nombre'] ?? "");

if ($nombre == "") {
    responder(false, "Escriba el nombre de la categoría.");
}

if (mb_strlen($nombre) > 60) {
    responder(false, "El nombre no puede tener más de 60 caracteres.");
}

$stmt = $conexion->prepare("SELECT id FROM categorias WHERE nombre = ?");
$stmt->bind_param("s", $nombre);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    responder(false, "Esa categoría ya existe.");
}

$stmt = $conexion->prepare("INSERT INTO categorias (nombre) VALUES (?)");
$stmt->bind_param("s", $nombre);
$stmt->execute();

$_SESSION['mensaje'] = array("tipo" => "success", "texto" => "La categoría " . $nombre . " se agregó.");
responder(true, "Categoría agregada.");
