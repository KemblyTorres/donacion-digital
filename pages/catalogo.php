<?php
// pages/catalogo.php
require_once __DIR__ . "/../includes/sesion.php";
require_once __DIR__ . "/../includes/conexion.php";

$titulo = "Catálogo de Donaciones";
$raiz = "../";
$css = array("catalogo.css");
$activo = "catalogo";
$scripts = array("catalogo.js");

include __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <div class="mb-4">
        <h1 class="h2 fw-bold text-dark">Catálogo de Donaciones</h1>
        <p class="text-muted">Bienes de primera necesidad disponibles para comunidades vulnerables.</p>
    </div>

   
    <div class="row g-3 mb-4 p-3 bg-light rounded-3 shadow-sm align-items-center">
        <div class="col-12 col-md-5">
            <input type="text" id="inputBuscar" class="form-control" placeholder="Buscar por palabra clave o descripción...">
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <select id="selectCategoria" class="form-select">
                <option value="">Todas las categorías</option>
                <?php
                $resCategorias = $conexion->query("SELECT nombre FROM categorias ORDER BY nombre ASC");
                if ($resCategorias) {
                    while ($cat = $resCategorias->fetch_assoc()) {
                        echo "<option value='" . htmlspecialchars($cat['nombre']) . "'>" . htmlspecialchars($cat['nombre']) . "</option>";
                    }
                }
                ?>
            </select>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <select id="selectProvincia" class="form-select">
                <option value="">Todas las provincias</option>
                <option value="San José">San José</option>
                <option value="Alajuela">Alajuela</option>
                <option value="Cartago">Cartago</option>
                <option value="Heredia">Heredia</option>
                <option value="Guanacaste">Guanacaste</option>
                <option value="Puntarenas">Puntarenas</option>
                <option value="Limón">Limón</option>
            </select>
        </div>
        <div class="col-12 col-md-1">
            <button type="button" class="btn btn-outline-secondary w-100" onclick="limpiarFiltros()">Limpiar</button>
        </div>
    </div>

  
    <div id="gridDonaciones" class="row g-4"></div>
</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
