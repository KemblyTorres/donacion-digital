<?php
// pages/mis-solicitudes.php
require_once __DIR__ . "/../includes/sesion.php";
require_once __DIR__ . "/../includes/conexion.php";

requiereRol(array("organizacion"));

$usuario = usuarioActual();
$id_org = $usuario['id'];

$titulo = "Mis Solicitudes";
$raiz = "../";
$css = array("catalogo.css");
$activo = "solicitudes";
$scripts = array();

include __DIR__ . "/../includes/header.php";


$stmt = $conexion->prepare("
    SELECT s.id, s.motivo, s.estado AS estado_solicitud, s.fecha_solicitud,
           d.id AS donacion_id, d.titulo AS donacion_titulo, d.provincia, u.nombre AS donante_nombre
    FROM solicitudes s
    INNER JOIN donaciones d ON s.donacion_id = d.id
    INNER JOIN usuarios u ON d.donante_id = u.id
    WHERE s.organizacion_id = ?
    ORDER BY s.fecha_solicitud DESC
");
$stmt->bind_param("i", $id_org);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-dark">Mis Solicitudes de Donación</h1>
            <p class="text-muted mb-0">Consulte el estado y seguimiento de las donaciones solicitadas por su
                organización.</p>
        </div>
    </div>

    <?php if (isset($_GET['exito'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ¡Solicitud enviada correctamente! Ahora se encuentra en estado <strong>Pendiente</strong> a la espera de
            respuesta del donante.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="py-3 px-3">Fecha</th>
                        <th scope="col" class="py-3">Donación</th>
                        <th scope="col" class="py-3">Donante</th>
                        <th scope="col" class="py-3">Provincia</th>
                        <th scope="col" class="py-3 px-3">Estado</th>
                    </tr>
                </thead>
                <tbody id="tbodySolicitudes">
                    <?php if ($resultado->num_rows === 0): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No ha realizado ninguna solicitud todavía.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php while ($s = $resultado->fetch_assoc()): ?>
                            <?php
                            $badgeClass = 'bg-warning text-dark';
                            if ($s['estado_solicitud'] === 'Aceptada')
                                $badgeClass = 'bg-success text-white';
                            if ($s['estado_solicitud'] === 'Rechazada')
                                $badgeClass = 'bg-danger text-white';
                            ?>
                            <tr>
                                <td class="px-3 text-secondary"><?= date('d/m/Y', strtotime($s['fecha_solicitud'])) ?></td>
                                <td>
                                    <a href="detalle-donacion.php?id=<?= $s['donacion_id'] ?>"
                                        class="fw-bold text-decoration-none text-dark">
                                        <?= htmlspecialchars($s['donacion_titulo']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($s['donante_nombre']) ?></td>
                                <td><?= htmlspecialchars($s['provincia']) ?></td>
                                <td class="px-3">
                                    <span class="badge <?= $badgeClass ?> px-3 py-2">
                                        <?= htmlspecialchars($s['estado_solicitud']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php
$stmt->close();
include __DIR__ . "/../includes/footer.php";
?>