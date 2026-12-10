<?php

require_once "../includes/sesion.php";

// Acceso: solo los donantes pueden entrar a esta página
requiereRol(array("donante"));

$titulo = "Mis donaciones";
$raiz = "../";
$css = array("donaciones.css");
$activo = "donaciones";
$scripts = array("donaciones.js");   // JS: validaciones del formulario antes de enviarlo

// Categorías: se leen de la base de datos (las administra el administrador)
$categorias = $conexion->query("SELECT id, nombre FROM categorias ORDER BY nombre");

// Mis donaciones: las del donante que inició sesión, con el nombre de su categoría
$usuario = usuarioActual();

$stmt = $conexion->prepare(
    "SELECT d.id, d.titulo, d.descripcion, d.cantidad, d.estado_bien, d.provincia,
            d.fotografia, d.estado, d.fecha_publicacion, c.nombre AS categoria
     FROM donaciones d
     INNER JOIN categorias c ON d.categoria_id = c.id
     WHERE d.donante_id = ?
     ORDER BY d.fecha_publicacion DESC"
);
$stmt->bind_param("i", $usuario['id']);
$stmt->execute();
$misDonaciones = $stmt->get_result();

// Mensajes: llegan en la dirección desde guardar.php (?ok=... o ?error=...)
$mensaje = "";
$tipoMensaje = "";

if (isset($_GET['ok'])) {
    $tipoMensaje = "alert-exito";

    if ($_GET['ok'] == "publicada") {
        $mensaje = "La donación se publicó correctamente.";
    } else if ($_GET['ok'] == "actualizada") {
        $mensaje = "La donación se actualizó correctamente.";
    } else if ($_GET['ok'] == "eliminada") {
        $mensaje = "La donación se eliminó correctamente.";
    }
}

if (isset($_GET['error'])) {
    $tipoMensaje = "alert-error";

    if ($_GET['error'] == "titulo") {
        $mensaje = "El título es obligatorio y debe tener máximo 80 caracteres.";
    } else if ($_GET['error'] == "categoria") {
        $mensaje = "Seleccione una categoría.";
    } else if ($_GET['error'] == "cantidad") {
        $mensaje = "La cantidad debe ser un número entre 1 y 999.";
    } else if ($_GET['error'] == "provincia") {
        $mensaje = "Seleccione una provincia válida.";
    } else if ($_GET['error'] == "estado") {
        $mensaje = "Seleccione un estado del bien válido.";
    } else if ($_GET['error'] == "foto") {
        $mensaje = "No se pudo subir la fotografía. Intente de nuevo.";
    } else if ($_GET['error'] == "fototipo") {
        $mensaje = "La fotografía debe ser una imagen JPG o PNG.";
    } else if ($_GET['error'] == "fotopeso") {
        $mensaje = "La fotografía debe pesar máximo 2 MB.";
    } else if ($_GET['error'] == "noeditable") {
        $mensaje = "Solo puede modificar sus propias donaciones mientras estén en estado Disponible.";
    } else if ($_GET['error'] == "noeliminable") {
        $mensaje = "Solo puede eliminar sus propias donaciones mientras estén en estado Disponible.";
    } else {
        $mensaje = "No se pudo completar la acción.";
    }
}

// Editar: si en la dirección viene ?editar=ID, se cargan los datos de esa donación en el formulario
$modoEditar = false;
$edicion = array(
    "id" => "",
    "titulo" => "",
    "descripcion" => "",
    "categoria_id" => "",
    "cantidad" => "",
    "estado_bien" => "",
    "provincia" => "",
    "fotografia" => ""
);

if (isset($_GET['editar'])) {

    // Editar: solo si es del donante y está Disponible
    $stmt = $conexion->prepare(
        "SELECT id, titulo, descripcion, categoria_id, cantidad, estado_bien, provincia, fotografia
         FROM donaciones
         WHERE id = ? AND donante_id = ? AND estado = 'Disponible'"
    );
    $stmt->bind_param("ii", $_GET['editar'], $usuario['id']);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();

    if ($fila != null) {
        $edicion = $fila;
        $modoEditar = true;
    } else {
        $tipoMensaje = "alert-error";
        $mensaje = "Solo puede modificar sus propias donaciones mientras estén en estado Disponible.";
    }
}

// Eliminar: si en la dirección viene ?eliminar=ID, esa tarjeta muestra el aviso de confirmación
$idEliminar = "";

if (isset($_GET['eliminar'])) {
    $idEliminar = $_GET['eliminar'];
}

include "../includes/header.php";

?>

  <main class="container py-5">

    <!-- Mensaje: éxito o error -->
    <?php if ($mensaje != "") { ?>
      <div class="<?php echo $tipoMensaje; ?> mb-4"><?php echo $mensaje; ?></div>
    <?php } ?>

    <!-- Formulario: publicar y editar -->
    <section id="seccionFormulario">
      <?php if ($modoEditar == true) { ?>
        <h2 id="tituloFormulario">Editar donación</h2>
      <?php } else { ?>
        <h2 id="tituloFormulario">Publicar donación</h2>
      <?php } ?>
      <p>Los campos marcados con (<span class="obligatorio">*</span>) son obligatorios.</p>

      <!-- Fotografía: enctype es necesario para poder enviarla -->
      <!-- Validar: onsubmit llama a validarDonacion() (donaciones.js); si devuelve false, no se envía -->
      <form id="formDonacion" method="post" action="../php/donaciones/guardar.php" enctype="multipart/form-data" novalidate onsubmit="return validarDonacion();">
        <input type="hidden" id="idDonacion" name="id" value="<?php echo $edicion['id']; ?>"> <!-- ID: de la donación (vacío = publicar) -->

        <div class="mb-3">
          <label for="titulo" class="form-label">Título <span class="obligatorio">*</span></label>
          <input type="text" id="titulo" name="titulo" class="form-control" maxlength="80" placeholder="Ej: Ropa de niño talla 8" value="<?php echo e($edicion['titulo']); ?>">
          <div class="text-danger" id="errorTitulo"></div>
        </div>

        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción</label>
          <textarea id="descripcion" name="descripcion" class="form-control" rows="3" placeholder="Detalles del bien: talla, marca, modelo, medidas..."><?php echo e($edicion['descripcion']); ?></textarea>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="categoria" class="form-label">Categoría <span class="obligatorio">*</span></label>
            <select id="categoria" name="categoria_id" class="form-select">
              <option value="">Seleccione una categoría</option>
              <!-- Categorías: una opción por cada categoría de la base de datos -->
              <?php while ($cat = $categorias->fetch_assoc()) { ?>
              <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $edicion['categoria_id']) { echo "selected"; } ?>><?php echo e($cat['nombre']); ?></option>
              <?php } ?>
            </select>
            <div class="text-danger" id="errorCategoria"></div>
          </div>

          <div class="col-md-6 mb-3">
            <label for="provincia" class="form-label">Provincia <span class="obligatorio">*</span></label>
            <select id="provincia" name="provincia" class="form-select">
              <option value="">Seleccione una provincia</option>
              <!-- Provincias: una opción por cada provincia de la lista PROVINCIAS (sesion.php) -->
              <?php foreach (PROVINCIAS as $provincia) { ?>
              <option value="<?php echo $provincia; ?>" <?php if ($provincia == $edicion['provincia']) { echo "selected"; } ?>><?php echo $provincia; ?></option>
              <?php } ?>
            </select>
            <div class="text-danger" id="errorProvincia"></div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="cantidad" class="form-label">Cantidad <span class="obligatorio">*</span></label>
            <input type="number" id="cantidad" name="cantidad" class="form-control" min="1" max="999" placeholder="Ej: 5" value="<?php echo $edicion['cantidad']; ?>">
            <div class="text-danger" id="errorCantidad"></div>
          </div>

          <div class="col-md-6 mb-3">
            <label for="estado_bien" class="form-label">Estado del bien</label>
            <select id="estado_bien" name="estado_bien" class="form-select">
              <option value="">Seleccione el estado</option>
              <!-- Estado del bien: una opción por cada estado de la lista ESTADOS_BIEN (sesion.php) -->
              <?php foreach (ESTADOS_BIEN as $estadoBien) { ?>
              <option value="<?php echo $estadoBien; ?>" <?php if ($estadoBien == $edicion['estado_bien']) { echo "selected"; } ?>><?php echo $estadoBien; ?></option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label for="fotografia" class="form-label">Fotografía (opcional, JPG o PNG, máximo 2 MB)</label>
          <input type="file" id="fotografia" name="fotografia" class="form-control" accept="image/png, image/jpeg">
          <div class="text-danger" id="errorFotografia"></div>

          <!-- Foto actual: al editar, si la donación ya tiene foto se muestra una miniatura -->
          <?php if ($modoEditar == true && $edicion['fotografia'] != "") { ?>
            <div class="mt-2">
              <img src="../<?php echo e($edicion['fotografia']); ?>" class="img-thumbnail" width="150" alt="Foto actual de la donación">
              <p class="texto-secundario small mb-0">Foto actual. Si elige otra, se reemplaza; si no, se mantiene.</p>
            </div>
          <?php } ?>
        </div>

        <?php if ($modoEditar == true) { ?>
          <button type="submit" id="btnGuardar" class="btn btn-donacion">Guardar cambios</button>
        <?php } else { ?>
          <button type="submit" id="btnGuardar" class="btn btn-donacion">Publicar</button>
        <?php } ?>
        <a href="donaciones.php" id="btnCancelar" class="btn btn-donacion-borde">Cancelar</a>
      </form>
    </section>


    <!-- Mis donaciones: lista en tarjetas -->
    <section id="seccionMisDonaciones" class="mt-5">

      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <h2 class="h4 mb-0">Mis donaciones (<?php echo $misDonaciones->num_rows; ?>)</h2>
        <a href="#seccionFormulario" class="btn btn-donacion btn-sm">+ Publicar nueva donación</a>
      </div>

      <p class="texto-secundario">
        Aquí puede consultar las donaciones que ha publicado. Solo puede editar o eliminar
        las que se encuentran en estado <strong>Disponible</strong>.
      </p>

      <div class="d-flex flex-wrap gap-2 mb-4">
        <span class="badge bg-success">Disponible</span>
        <span class="badge bg-warning text-dark">Solicitada</span>
        <span class="badge bg-info text-dark">Aceptada</span>
        <span class="badge bg-secondary">Entregada</span>
      </div>

      <?php if ($misDonaciones->num_rows == 0) { ?>

        <div class="alert-exito">
          Aún no ha publicado donaciones.
          <a href="#seccionFormulario">Publique su primera donación</a>.
        </div>

      <?php } else { ?>

        <div id="listaDonaciones" class="row">

          <?php while ($d = $misDonaciones->fetch_assoc()) {

            // Estado: color de la etiqueta
            $colorEstado = "";
            if ($d['estado'] == "Disponible") {
                $colorEstado = "bg-success";
            } else if ($d['estado'] == "Solicitada") {
                $colorEstado = "bg-warning text-dark";
            } else if ($d['estado'] == "Aceptada") {
                $colorEstado = "bg-info text-dark";
            } else if ($d['estado'] == "Entregada") {
                $colorEstado = "bg-secondary";
            }

            // Estado del bien: si no se eligió
            $textoEstadoBien = $d['estado_bien'];
            if ($textoEstadoBien == "") {
                $textoEstadoBien = "No indicado";
            }
          ?>

          <div class="col-md-6 col-lg-4 mb-4" id="donacion-<?php echo $d['id']; ?>">
            <div class="card h-100">

              <?php if ($d['fotografia'] != "") { ?>
                <img src="../<?php echo e($d['fotografia']); ?>" class="card-img-top" alt="Foto de la donación">
              <?php } ?>

              <div class="card-body">
                <span class="badge <?php echo $colorEstado; ?>"><?php echo $d['estado']; ?></span>
                <h3 class="h5 mt-2"><?php echo e($d['titulo']); ?></h3>
                <p class="texto-secundario mb-0">
                  Descripción: <?php echo e($d['descripcion']); ?><br>
                  Categoría: <?php echo e($d['categoria']); ?><br>
                  Cantidad: <?php echo $d['cantidad']; ?><br>
                  Provincia: <?php echo e($d['provincia']); ?><br>
                  Estado del bien: <?php echo e($textoEstadoBien); ?><br>
                  Publicada: <?php echo date("d/m/Y", strtotime($d['fecha_publicacion'])); ?>
                </p>

                <?php if ($d['estado'] != "Disponible") { ?>
                  <p class="text-danger small mt-2 mb-0">No se puede modificar porque está <?php echo $d['estado']; ?>.</p>
                <?php } ?>
              </div>

              <div class="card-footer bg-white d-flex gap-2">
                <!-- Editar: lleva a esta misma página con ?editar=ID (solo si está Disponible) -->
                <?php if ($d['estado'] == "Disponible") { ?>
                  <a href="donaciones.php?editar=<?php echo $d['id']; ?>#seccionFormulario" class="btn btn-editar btn-sm">Editar</a>
                <?php } else { ?>
                  <button type="button" class="btn btn-editar btn-sm" disabled>Editar</button>
                <?php } ?>

                <!-- Eliminar: lleva a esta misma página con ?eliminar=ID para pedir confirmación (solo si está Disponible) -->
                <?php if ($d['estado'] == "Disponible") { ?>
                  <a href="donaciones.php?eliminar=<?php echo $d['id']; ?>#donacion-<?php echo $d['id']; ?>" class="btn btn-eliminar btn-sm">Eliminar</a>
                <?php } else { ?>
                  <button type="button" class="btn btn-eliminar btn-sm" disabled>Eliminar</button>
                <?php } ?>
              </div>

              <!-- Confirmación: solo aparece en la tarjeta que se quiere eliminar -->
              <?php if ($d['id'] == $idEliminar && $d['estado'] == "Disponible") { ?>
                <div class="alert-aviso m-3 mt-0">
                  <p class="mb-2"><strong>¿Seguro que desea eliminar esta donación?</strong> Esta acción no se puede deshacer.</p>
                  <form method="post" action="../php/donaciones/eliminar.php">
                    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Confirmar</button>
                    <a href="donaciones.php#seccionMisDonaciones" class="btn btn-donacion-borde btn-sm">Cancelar</a>
                  </form>
                </div>
              <?php } ?>

            </div>
          </div>

          <?php } ?>

        </div>

      <?php } ?>

    </section>

  </main>

<?php include "../includes/footer.php"; ?>