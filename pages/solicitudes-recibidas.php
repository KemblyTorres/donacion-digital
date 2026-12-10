<?php

require_once __DIR__ . "/../includes/sesion.php";

requiereRol(array("donante"));

$usuario = usuarioActual();

$mensaje = null;
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}

// donaciones del donante que tienen al menos una solicitud
$stmt = $conexion->prepare("SELECT d.id, d.titulo, d.cantidad, d.provincia, d.estado, c.nombre AS categoria
                            FROM donaciones d
                            JOIN categorias c ON c.id = d.categoria_id
                            WHERE d.donante_id = ?
                              AND EXISTS (SELECT 1 FROM solicitudes s WHERE s.donacion_id = d.id)
                            ORDER BY d.fecha_publicacion DESC");
$stmt->bind_param("i", $usuario['id']);
$stmt->execute();
$donaciones = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $conexion->prepare("SELECT s.id, s.donacion_id, s.motivo, s.telefono, s.estado, s.fecha_solicitud,
                                   o.nombre AS organizacion
                            FROM solicitudes s
                            JOIN donaciones d ON d.id = s.donacion_id
                            JOIN usuarios o ON o.id = s.organizacion_id
                            WHERE d.donante_id = ?
                            ORDER BY s.fecha_solicitud");
$stmt->bind_param("i", $usuario['id']);
$stmt->execute();
$solicitudes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


function etiqueta($estado) {
    return '<span class="pill pill-' . strtolower($estado) . '">' . e($estado) . '</span>';
}


$titulo = "Solicitudes Recibidas";
$raiz = "../";
$css = array("admin.css");
$activo = "recibidas";
$scripts = array("recibidas.js");

include __DIR__ . "/../includes/header.php";

?>

    <main class="container py-5">

        <div class="mb-4">
            <h1 class="h2 fw-bold text-dark">Solicitudes Recibidas</h1>
            <p class="texto-secundario">Revise las solicitudes de las organizaciones, acepte o rechace cada una y registre la entrega de sus donaciones.</p>
        </div>

        <?php if ($mensaje) { ?>
            <div id="mensaje" class="alert alert-<?php echo $mensaje['tipo']; ?> mensaje-fijo mb-4"><?php echo e($mensaje['texto']); ?></div>
        <?php } else { ?>
            <div id="mensaje" style="display: none;"></div>
        <?php } ?>

        <?php foreach ($donaciones as $d) { ?>
            <section class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <h2 class="titulo-tarjeta"><?php echo e($d['titulo']); ?></h2>
                            <small class="texto-secundario"><?php echo e($d['categoria']); ?> · <?php echo e($d['provincia']); ?> · Cantidad: <?php echo $d['cantidad']; ?></small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <?php echo etiqueta($d['estado']); ?>
                            <?php if ($d['estado'] == "Aceptada") { ?>
                                <button type="button" class="btn btn-donacion btn-sm" data-bs-toggle="modal" data-bs-target="#modalConfirmar"
                                    onclick="prepararEntrega(<?php echo $d['id']; ?>)">Marcar como entregada</button>
                            <?php } else if ($d['estado'] == "Entregada") { ?>
                                <span class="texto-secundario small">✔ Entrega registrada</span>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table tabla-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Organización</th>
                                    <th>Motivo</th>
                                    <th>Teléfono</th>
                                    <th>Estado</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($solicitudes as $s) { ?>
                                    <?php if ($s['donacion_id'] == $d['id']) { ?>
                                        <tr>
                                            <td class="texto-secundario text-nowrap"><?php echo date("d/m/Y", strtotime($s['fecha_solicitud'])); ?></td>
                                            <td class="text-nowrap"><?php echo e($s['organizacion']); ?></td>
                                            <td><?php echo e($s['motivo']); ?></td>
                                            <td class="text-nowrap"><?php echo e($s['telefono']); ?></td>
                                            <td><?php echo etiqueta($s['estado']); ?></td>
                                            <td class="text-end text-nowrap">
                                                <?php if ($s['estado'] == "Pendiente") { ?>
                                                    <button type="button" class="btn btn-sm btn-donacion" onclick="aceptarSolicitud(<?php echo $s['id']; ?>)">Aceptar</button>
                                                    <button type="button" class="btn btn-sm btn-eliminar" data-bs-toggle="modal" data-bs-target="#modalConfirmar"
                                                        onclick="prepararRechazo(<?php echo $s['id']; ?>)">Rechazar</button>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        <?php } ?>

        <?php if (count($donaciones) == 0) { ?>
            <div class="card card-body text-center texto-secundario py-5">Todavía no ha recibido solicitudes.</div>
        <?php } ?>

    </main>

    <!-- ventana de confirmacion -->
    <div class="modal fade" id="modalConfirmar" tabindex="-1" aria-labelledby="modalTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-confirmar">
                <span class="icono-dato icono-rojo mb-3" id="modalIcono">🗑️</span>
                <h2 class="h4 fw-bold" id="modalTitulo"></h2>
                <p class="texto-secundario mb-0" id="modalTexto"></p>
                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-donacion-borde flex-fill" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-peligro flex-fill" id="modalBoton" data-bs-dismiss="modal" onclick="confirmarAccion()"></button>
                </div>
            </div>
        </div>
    </div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
