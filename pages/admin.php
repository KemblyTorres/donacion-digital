<?php

require_once __DIR__ . "/../includes/sesion.php";

requiereRol(array("administrador"));

$mensaje = null;
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}

// resumen
$resumen = $conexion->query("SELECT
    (SELECT COUNT(*) FROM usuarios) AS usuarios,
    (SELECT COUNT(*) FROM usuarios WHERE rol = 'organizacion' AND estado = 'Activo') AS organizaciones,
    (SELECT COUNT(*) FROM donaciones WHERE estado = 'Disponible') AS disponibles,
    (SELECT COUNT(*) FROM donaciones WHERE estado = 'Entregada') AS entregadas,
    (SELECT COUNT(*) FROM solicitudes WHERE estado = 'Pendiente') AS pendientes,
    (SELECT COUNT(*) FROM categorias) AS categorias")->fetch_assoc();

$usuarios = $conexion->query("SELECT id, nombre, correo, rol, estado, fecha_registro
                              FROM usuarios ORDER BY id")->fetch_all(MYSQLI_ASSOC);

$categorias = $conexion->query("SELECT c.id, c.nombre, COUNT(d.id) AS total
                                FROM categorias c LEFT JOIN donaciones d ON d.categoria_id = c.id
                                GROUP BY c.id, c.nombre ORDER BY c.nombre")->fetch_all(MYSQLI_ASSOC);

$donaciones = $conexion->query("SELECT d.id, d.titulo, d.provincia, d.estado, u.nombre AS donante, c.nombre AS categoria
                                FROM donaciones d
                                JOIN usuarios u ON u.id = d.donante_id
                                JOIN categorias c ON c.id = d.categoria_id
                                ORDER BY d.fecha_publicacion DESC")->fetch_all(MYSQLI_ASSOC);

$solicitudes = $conexion->query("SELECT s.fecha_solicitud, s.motivo, s.estado, d.titulo,
                                        o.nombre AS organizacion, u.nombre AS donante
                                 FROM solicitudes s
                                 JOIN donaciones d ON d.id = s.donacion_id
                                 JOIN usuarios o ON o.id = s.organizacion_id
                                 JOIN usuarios u ON u.id = d.donante_id
                                 ORDER BY s.fecha_solicitud DESC")->fetch_all(MYSQLI_ASSOC);


function iniciales($nombre) {
    $partes = explode(" ", $nombre);

    if (count($partes) == 1) {
        return mb_strtoupper(mb_substr($nombre, 0, 2));
    }

    return mb_strtoupper(mb_substr($partes[0], 0, 1) . mb_substr($partes[1], 0, 1));
}

function etiqueta($estado) {
    return '<span class="pill pill-' . strtolower($estado) . '">' . e($estado) . '</span>';
}

function fecha($fecha) {
    return date("d/m/Y", strtotime($fecha));
}


$titulo = "Panel de Administración";
$raiz = "../";
$css = array("admin.css");
$activo = "";
$scripts = array("admin.js");

include __DIR__ . "/../includes/header.php";

?>

    <div class="admin-contenedor">

        <!-- menu lateral -->
        <aside class="admin-menu">
            <p class="admin-menu-titulo">Navegación</p>
            <nav>
                <a href="#dashboard" id="menuDashboard" class="activo" onclick="marcarMenu('menuDashboard')">Dashboard</a>
                <a href="#usuarios" id="menuUsuarios" onclick="marcarMenu('menuUsuarios')">Usuarios</a>
                <a href="#categorias" id="menuCategorias" onclick="marcarMenu('menuCategorias')">Categorías</a>
                <a href="#donaciones" id="menuDonaciones" onclick="marcarMenu('menuDonaciones')">Donaciones</a>
                <a href="#solicitudes" id="menuSolicitudes" onclick="marcarMenu('menuSolicitudes')">Solicitudes <span class="menu-contador"><?php echo $resumen['pendientes']; ?></span></a>
            </nav>
        </aside>

        <main class="admin-contenido">

            <?php if ($mensaje) { ?>
                <div id="mensaje" class="alert alert-<?php echo $mensaje['tipo']; ?> mensaje-fijo"><?php echo e($mensaje['texto']); ?></div>
            <?php } else { ?>
                <div id="mensaje" style="display: none;"></div>
            <?php } ?>

            <!-- resumen -->
            <section id="dashboard">
                <h1 class="titulo-panel">Panel de Administración</h1>
                <p class="texto-secundario mb-4">Monitoree la actividad de la plataforma y gestione usuarios, categorías, donaciones y solicitudes.</p>

                <div class="row g-4">
                    <div class="col-xl-8">
                        <div class="row g-3">
                            <div class="col-sm-6 col-lg-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <span class="icono-dato icono-verde">👥</span>
                                        <p class="numero-dato"><?php echo $resumen['usuarios']; ?></p>
                                        <h2 class="h6 fw-bold mb-1">Usuarios Registrados</h2>
                                        <small class="texto-secundario">Total en la plataforma</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <span class="icono-dato icono-azul">🏢</span>
                                        <p class="numero-dato"><?php echo $resumen['organizaciones']; ?></p>
                                        <h2 class="h6 fw-bold mb-1">Organizaciones Activas</h2>
                                        <small class="texto-secundario">Pueden solicitar donaciones</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <span class="icono-dato icono-morado">📦</span>
                                        <p class="numero-dato"><?php echo $resumen['disponibles']; ?></p>
                                        <h2 class="h6 fw-bold mb-1">Donaciones Disponibles</h2>
                                        <small class="texto-secundario">Publicadas actualmente</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <span class="icono-dato icono-verde">✅</span>
                                        <p class="numero-dato"><?php echo $resumen['entregadas']; ?></p>
                                        <h2 class="h6 fw-bold mb-1">Donaciones Entregadas</h2>
                                        <small class="texto-secundario">Histórico total</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <span class="icono-dato icono-naranja">⏳</span>
                                        <p class="numero-dato"><?php echo $resumen['pendientes']; ?></p>
                                        <h2 class="h6 fw-bold mb-1">Solicitudes Pendientes</h2>
                                        <small class="texto-secundario">Esperan respuesta del donante</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <span class="icono-dato icono-rojo">🏷️</span>
                                        <p class="numero-dato"><?php echo $resumen['categorias']; ?></p>
                                        <h2 class="h6 fw-bold mb-1">Categorías</h2>
                                        <small class="texto-secundario">Disponibles para publicar</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h2 class="titulo-tarjeta mb-2">Actividad reciente</h2>
                                <ul class="lista-actividad">
                                    <?php for ($i = 0; $i < count($solicitudes) && $i < 5; $i++) { ?>
                                        <li>
                                            <span class="icono-dato icono-naranja">📥</span>
                                            <div>
                                                <p class="mb-1">Solicitud <?php echo strtolower($solicitudes[$i]['estado']); ?>: <?php echo e($solicitudes[$i]['titulo']); ?></p>
                                                <small class="texto-secundario"><?php echo fecha($solicitudes[$i]['fecha_solicitud']); ?></small>
                                            </div>
                                        </li>
                                    <?php } ?>
                                    <?php if (count($solicitudes) == 0) { ?>
                                        <li class="texto-secundario">Todavía no hay actividad.</li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- usuarios -->
            <section id="usuarios" class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <h2 class="titulo-tarjeta">Gestión de Usuarios</h2>
                            <p class="texto-secundario small mb-0">Active o desactive cuentas. Un usuario inactivo no puede iniciar sesión.</p>
                        </div>
                        <span class="pill pill-activo"><?php echo count($usuarios); ?> usuarios</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table tabla-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Correo</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th>Registro</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usuarios as $u) { ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="avatar avatar-<?php echo $u['rol']; ?>"><?php echo e(iniciales($u['nombre'])); ?></span>
                                                <strong><?php echo e($u['nombre']); ?></strong>
                                            </div>
                                        </td>
                                        <td class="texto-secundario"><?php echo e($u['correo']); ?></td>
                                        <td><span class="pill pill-<?php echo $u['rol']; ?>"><?php echo nombreDelRol($u['rol']); ?></span></td>
                                        <td><?php echo etiqueta($u['estado']); ?></td>
                                        <td class="texto-secundario text-nowrap"><?php echo fecha($u['fecha_registro']); ?></td>
                                        <td>
                                            <?php if ($u['rol'] != "administrador") { ?>
                                                <?php if ($u['estado'] == "Activo") { ?>
                                                    <button type="button" class="btn btn-sm btn-eliminar" onclick="cambiarEstadoUsuario(<?php echo $u['id']; ?>)">Desactivar</button>
                                                <?php } else { ?>
                                                    <button type="button" class="btn btn-sm btn-accion" onclick="cambiarEstadoUsuario(<?php echo $u['id']; ?>)">Activar</button>
                                                <?php } ?>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- categorias -->
            <section id="categorias" class="card">
                <div class="card-body">
                    <h2 class="titulo-tarjeta">Categorías</h2>
                    <p class="texto-secundario small">Una categoría con donaciones asociadas no se puede eliminar.</p>

                    <div class="row g-4">
                        <div class="col-md-5">
                            <form id="formCategoria" novalidate onsubmit="agregarCategoria(); return false;">
                                <label for="nombreCategoria" class="form-label">Nueva categoría</label>
                                <input type="text" id="nombreCategoria" class="form-control" maxlength="60" placeholder="Ej. Artículos de higiene">
                                <span class="mensaje-error" id="errorCategoria"></span>
                                <button type="submit" class="btn btn-donacion mt-3">Agregar categoría</button>
                            </form>
                        </div>
                        <div class="col-md-7">
                            <ul class="lista-admin">
                                <?php foreach ($categorias as $c) { ?>
                                    <li>
                                        <div>
                                            <strong><?php echo e($c['nombre']); ?></strong>
                                            <small class="d-block texto-secundario">
                                                <?php echo $c['total'] == 1 ? "1 donación asociada" : $c['total'] . " donaciones asociadas"; ?>
                                            </small>
                                        </div>
                                        <?php if ($c['total'] > 0) { ?>
                                            <button type="button" class="btn btn-sm btn-eliminar" disabled>Eliminar</button>
                                        <?php } else { ?>
                                            <button type="button" class="btn btn-sm btn-eliminar" data-bs-toggle="modal" data-bs-target="#modalConfirmar"
                                                data-nombre="<?php echo e($c['nombre']); ?>"
                                                onclick="prepararEliminarCategoria(<?php echo $c['id']; ?>, this)">Eliminar</button>
                                        <?php } ?>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- donaciones -->
            <section id="donaciones" class="card">
                <div class="card-body">
                    <h2 class="titulo-tarjeta">Donaciones Registradas</h2>
                    <p class="texto-secundario small">Todas las donaciones publicadas en la plataforma y su estado actual.</p>
                    <ul class="lista-admin">
                        <?php foreach ($donaciones as $d) { ?>
                            <li>
                                <div>
                                    <strong><?php echo e($d['titulo']); ?></strong>
                                    <small class="d-block texto-secundario"><?php echo e($d['donante']); ?> · <?php echo e($d['categoria']); ?> · <?php echo e($d['provincia']); ?></small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <?php echo etiqueta($d['estado']); ?>
                                    <a href="detalle-donacion.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-accion">Ver</a>
                                </div>
                            </li>
                        <?php } ?>
                        <?php if (count($donaciones) == 0) { ?>
                            <li class="texto-secundario">No hay donaciones registradas.</li>
                        <?php } ?>
                    </ul>
                </div>
            </section>

            <!-- solicitudes -->
            <section id="solicitudes" class="card">
                <div class="card-body">
                    <h2 class="titulo-tarjeta">Solicitudes Realizadas</h2>
                    <p class="texto-secundario small">Solicitudes enviadas por las organizaciones beneficiarias.</p>
                    <div class="table-responsive">
                        <table class="table tabla-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Donación</th>
                                    <th>Organización</th>
                                    <th>Donante</th>
                                    <th>Motivo</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($solicitudes as $s) { ?>
                                    <tr>
                                        <td class="texto-secundario text-nowrap"><?php echo fecha($s['fecha_solicitud']); ?></td>
                                        <td><strong><?php echo e($s['titulo']); ?></strong></td>
                                        <td><?php echo e($s['organizacion']); ?></td>
                                        <td><?php echo e($s['donante']); ?></td>
                                        <td class="texto-secundario"><?php echo e($s['motivo']); ?></td>
                                        <td><?php echo etiqueta($s['estado']); ?></td>
                                    </tr>
                                <?php } ?>
                                <?php if (count($solicitudes) == 0) { ?>
                                    <tr><td colspan="6" class="text-center texto-secundario py-4">No hay solicitudes registradas.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- ventana de confirmacion -->
    <div class="modal fade" id="modalConfirmar" tabindex="-1" aria-labelledby="modalTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-confirmar">
                <span class="icono-dato icono-rojo mb-3">🗑️</span>
                <h2 class="h4 fw-bold" id="modalTitulo">¿Eliminar categoría?</h2>
                <p class="texto-secundario mb-0" id="modalTexto"></p>
                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-donacion-borde flex-fill" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-peligro flex-fill" data-bs-dismiss="modal" onclick="eliminarCategoria()">Eliminar</button>
                </div>
            </div>
        </div>
    </div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
