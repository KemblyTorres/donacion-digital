<?php

// Conexión a MySQL.
// Si en su computadora la contraseña o el puerto son distintos, NO edite este archivo:
// copie includes/config.local.example.php como includes/config.local.php y cambie los datos ahí.
// Ese archivo está en .gitignore, así cada integrante tiene su propia configuración.

$host = "localhost";
$usuarioBD = "root";
$claveBD = "";
$baseDatos = "donacion_digital";
$puerto = 3306;

if (file_exists(__DIR__ . "/config.local.php")) {
    require __DIR__ . "/config.local.php";
}

try {

    $conexion = new mysqli($host, $usuarioBD, $claveBD, $baseDatos, $puerto);
    $conexion->set_charset("utf8mb4");

} catch (Exception $e) {

    die("Error de conexión con la base de datos: " . $e->getMessage());
}