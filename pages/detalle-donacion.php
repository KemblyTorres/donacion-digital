<?php
// pages/detalle-donacion.php
require_once __DIR__ . "/../includes/sesion.php";
require_once __DIR__ . "/../includes/conexion.php";

$id_donacion = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_donacion <= 0) {
    header("Location: catalogo.php");
    exit();
}


$stmt = $conexion->prepare("
    SELECT d.*, c.nombre AS categoria, u.nombre AS donante_nombre
    FROM donaciones d
    INNER JOIN categorias c ON d.categoria_id = c.id
    INNER JOIN usuarios u ON d.donante_id = u.id
    WHERE d.id = ?
    LIMIT 1
");
$stmt->bind_param("i", $id_donacion);
$stmt->execute();
$donacion = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$donacion) {
    header("Location: catalogo.php");
    exit();
}



$usuario = usuarioActual();
$yaSolicitada = false;
$esOrganizacion = ($usuario != null && $usuario['rol'] === 'organizacion');


if ($esOrganizacion) {
    $id_org = $usuario['id'];

    $stmtCheck = $conexion->prepare("SELECT id FROM solicitudes WHERE donacion_id = ? AND organizacion_id = ?");
    $stmtCheck->bind_param("ii", $id_donacion, $id_org);
    $stmtCheck->execute();
    if ($stmtCheck->get_result()->num_rows > 0) {
        $yaSolicitada = true;
    }
    $stmtCheck->close();
}


$colorEstado = 'bg-success';
if ($donacion['estado'] === 'Solicitada') {
    $colorEstado = 'bg-warning text-dark';
} else if ($donacion['estado'] === 'Aceptada') {
    $colorEstado = 'bg-info text-dark';
} else if ($donacion['estado'] === 'Entregada') {
    $colorEstado = 'bg-secondary';
}

$titulo = $donacion['titulo'];
$raiz = "../";
$css = array("catalogo.css");
$activo = "catalogo";
$scripts = array();

include __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <a href="catalogo.php" class="btn btn-outline-secondary btn-sm mb-4">&larr; Regresar al Catálogo</a>

    <div class="row g-4 align-items-center bg-white p-4 rounded-3 shadow-sm border">
        <div class="col-12 col-md-5">
            <?php if (!empty($donacion['fotografia'])): ?>
                <?php $src = (strpos($donacion['fotografia'], 'http') === 0) ? $donacion['fotografia'] : "../{$donacion['fotografia']}"; ?>
                <img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($donacion['titulo']) ?>"
                    class="img-fluid rounded-3 shadow-sm w-100" style="max-height: 400px; object-fit: cover;">
            <?php else: ?>
                <div class="text-center py-5 bg-light rounded-3 fs-1">📦</div>
            <?php endif; ?>
        </div>

        <div class="col-12 col-md-7">
            <span class="badge <?= $colorEstado ?> mb-2"><?= htmlspecialchars($donacion['estado']) ?></span>
            <h1 class="h2 fw-bold text-dark"><?= htmlspecialchars($donacion['titulo']) ?></h1>
            <p class="text-secondary mt-3"><?= nl2br(htmlspecialchars($donacion['descripcion'])) ?></p>

            <ul class="list-group list-group-flush my-3">
                <li class="list-group-item px-0"><strong>Categoría:</strong>
                    <?= htmlspecialchars($donacion['categoria']) ?>
                </li>
                <li class="list-group-item px-0"><strong>Cantidad disponible:</strong>
                    <?= htmlspecialchars($donacion['cantidad']) ?> unidades
                </li>
                <li class="list-group-item px-0"><strong>Condición del bien:</strong>
                    <?= htmlspecialchars($donacion['estado_bien']) ?>
                </li>
                <li class="list-group-item px-0"><strong>Ubicación:</strong>
                    <?= htmlspecialchars($donacion['provincia']) ?>, Costa Rica
                </li>
                <li class="list-group-item px-0"><strong>Donante:</strong>
                    <?= htmlspecialchars($donacion['donante_nombre']) ?>
                </li>
            </ul>

            <?php if ($yaSolicitada): ?>
                <div class="alert alert-info mb-0">Su organización ya solicitó esta donación. Puede ver su progreso en <a
                        href="mis-solicitudes.php" class="fw-bold">Mis Solicitudes</a>.</div>
            <?php elseif ($donacion['estado'] !== 'Disponible' && $donacion['estado'] !== 'Solicitada'): ?>
                <div class="alert alert-secondary mb-0">Esta donación ya no se encuentra disponible para nuevas solicitudes.
                </div>
            <?php elseif ($esOrganizacion): ?>
                <button type="button" class="btn btn-success btn-lg mt-2 fw-semibold" data-bs-toggle="modal"
                    data-bs-target="#modalSolicitud">
                    Solicitar esta donación
                </button>
            <?php elseif ($usuario == null): ?>
                <div class="alert alert-warning mb-0">Debe <a href="login.php" class="fw-bold">iniciar sesión</a> como
                    organización para solicitar este bien.</div>
            <?php else: ?>
                <div class="alert alert-secondary mb-0">Solo las organizaciones comunitarias pueden solicitar donaciones.
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>


<?php if ($esOrganizacion && !$yaSolicitada && ($donacion['estado'] === 'Disponible' || $donacion['estado'] === 'Solicitada')): ?>
    <div class="modal fade" id="modalSolicitud" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="procesar-solicitud.php" method="POST">
                    <input type="hidden" name="id_donacion" value="<?= $donacion['id'] ?>">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Solicitar Donación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Motivo de la solicitud (mínimo 20 caracteres):</label>
                            <textarea name="motivo" class="form-control" rows="4" required minlength="20"
                                placeholder="Indique cómo beneficiará este recurso a su comunidad..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Teléfono de contacto:</label>
                            <input type="text" name="telefono" class="form-control" required placeholder="Ej: 8888-1122">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success fw-semibold">Confirmar Solicitud</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . "/../includes/footer.php"; ?>