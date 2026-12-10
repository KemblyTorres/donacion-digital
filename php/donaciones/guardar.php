<?php

require_once "../../includes/sesion.php";

// Sesión: solo un donante con sesión iniciada puede publicar o editar
$usuario = usuarioActual();

if ($usuario == null || $usuario['rol'] != "donante") {
    header("Location: ../../pages/login.php");
    exit();
}

// Datos: llegan del formulario por el name de cada campo
$id = $_POST['id'];   // vacío = publicar, con número = editar
$titulo = $_POST['titulo'];
$descripcion = $_POST['descripcion'];
$categoria_id = $_POST['categoria_id'];
$cantidad = $_POST['cantidad'];
$estado_bien = $_POST['estado_bien'];
$provincia = $_POST['provincia'];

// Fotografía: llega en $_FILES (no en $_POST)
$foto = $_FILES['fotografia'];
$extension = "";   // Extensión: se llena al validar la foto


// Validaciones: se repiten en el servidor aunque el JS ya las haga
$error = "";

if ($titulo == "" || mb_strlen($titulo) > 80) {   // mb_strlen: cuenta letras, no bytes (la ñ y las tildes ocupan 2 bytes)
    $error = "titulo";
} else if ($categoria_id == "") {
    $error = "categoria";
} else if ($cantidad == "" || !is_numeric($cantidad) || $cantidad < 1 || $cantidad > 999) {
    $error = "cantidad";
} else if (!in_array($provincia, PROVINCIAS)) {
    $error = "provincia";
} else if ($estado_bien != "" && !in_array($estado_bien, ESTADOS_BIEN)) {
    $error = "estado";
}

// Fotografía: solo se valida si se eligió una (error 4 = no se eligió ningún archivo)
if ($error == "" && $foto['error'] != 4) {

    // Extensión: la parte final del nombre (jpg, png...) en minúscula
    $extension = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

    if ($foto['error'] == 1 || $foto['error'] == 2) {   // 1 y 2: el archivo supera el límite de tamaño del servidor
        $error = "fotopeso";
    } else if ($foto['error'] != 0) {
        $error = "foto";
    } else if (!in_array($extension, array("jpg", "jpeg", "png"))) {
        $error = "fototipo";
    } else if ($foto['size'] > 2 * 1024 * 1024) {   // 2 MB
        $error = "fotopeso";
    }
}

if ($error != "") {

    // Error: si estaba editando, vuelve al formulario de edición de esa donación
    if ($id != "") {
        header("Location: ../../pages/donaciones.php?error=" . $error . "&editar=" . $id);
    } else {
        header("Location: ../../pages/donaciones.php?error=" . $error);
    }
    exit();
}

// Estado del bien: es opcional, si viene vacío se guarda como NULL
if ($estado_bien == "") {
    $estado_bien = null;
}

// Fotografía: si se eligió, se prepara un nombre único (todavía no se mueve a uploads/)
$rutaFoto = null;

if ($foto['error'] == 0) {
    $rutaFoto = "uploads/donacion_" . $usuario['id'] . "_" . time() . "." . $extension;
}

if ($id == "") {

    // Fotografía: se mueve de la carpeta temporal a uploads/
    if ($rutaFoto != null) {
        if (move_uploaded_file($foto['tmp_name'], "../../" . $rutaFoto) == false) {
            header("Location: ../../pages/donaciones.php?error=foto");
            exit();
        }
    }

    // Publicar: el estado (Disponible) y la fecha los pone la base de datos por defecto
    $stmt = $conexion->prepare(
        "INSERT INTO donaciones (donante_id, categoria_id, titulo, descripcion, cantidad, estado_bien, provincia, fotografia)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("iississs", $usuario['id'], $categoria_id, $titulo, $descripcion, $cantidad, $estado_bien, $provincia, $rutaFoto);
    $stmt->execute();

    header("Location: ../../pages/donaciones.php?ok=publicada");
    exit();

} else {

    // Editar: primero se revisa que sea del donante y que siga Disponible (y se lee su foto actual)
    $stmt = $conexion->prepare("SELECT id, fotografia FROM donaciones WHERE id = ? AND donante_id = ? AND estado = 'Disponible'");
    $stmt->bind_param("ii", $id, $usuario['id']);
    $stmt->execute();
    $existe = $stmt->get_result()->fetch_assoc();

    if ($existe == null) {
        header("Location: ../../pages/donaciones.php?error=noeditable");
        exit();
    }

    if ($rutaFoto == null) {

        // Actualizar sin foto nueva: se cambian los datos y la foto que tenía se queda igual
        $stmt = $conexion->prepare(
            "UPDATE donaciones
             SET categoria_id = ?, titulo = ?, descripcion = ?, cantidad = ?, estado_bien = ?, provincia = ?
             WHERE id = ? AND donante_id = ?"
        );
        $stmt->bind_param("ississii", $categoria_id, $titulo, $descripcion, $cantidad, $estado_bien, $provincia, $id, $usuario['id']);
        $stmt->execute();

    } else {

        // Fotografía: se mueve la nueva de la carpeta temporal a uploads/
        if (move_uploaded_file($foto['tmp_name'], "../../" . $rutaFoto) == false) {
            header("Location: ../../pages/donaciones.php?error=foto&editar=" . $id);
            exit();
        }

        // Actualizar con foto nueva: se cambian los datos y también la ruta de la foto
        $stmt = $conexion->prepare(
            "UPDATE donaciones
             SET categoria_id = ?, titulo = ?, descripcion = ?, cantidad = ?, estado_bien = ?, provincia = ?, fotografia = ?
             WHERE id = ? AND donante_id = ?"
        );
        $stmt->bind_param("ississsii", $categoria_id, $titulo, $descripcion, $cantidad, $estado_bien, $provincia, $rutaFoto, $id, $usuario['id']);
        $stmt->execute();

        // Foto vieja: si tenía una y el archivo existe, se borra de uploads/ porque ya nadie la usa
        if ($existe['fotografia'] != "" && file_exists("../../" . $existe['fotografia'])) {
            unlink("../../" . $existe['fotografia']);
        }
    }

    header("Location: ../../pages/donaciones.php?ok=actualizada");
    exit();
}