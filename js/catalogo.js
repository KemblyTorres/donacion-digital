// js/catalogo.js
document.addEventListener("DOMContentLoaded", function () {
    if (document.getElementById("gridDonaciones") != null) {
        mostrarCatalogo();

        document.getElementById("inputBuscar").addEventListener("input", mostrarCatalogo);
        document.getElementById("selectCategoria").addEventListener("change", mostrarCatalogo);
        document.getElementById("selectProvincia").addEventListener("change", mostrarCatalogo);
    }
});


function escapar(texto) {
    let div = document.createElement("div");
    div.textContent = texto;
    return div.innerHTML.replace(/"/g, "&quot;");
}

function mostrarCatalogo() {
    let input = document.getElementById("inputBuscar");
    let cat = document.getElementById("selectCategoria");
    let prov = document.getElementById("selectProvincia");

    let texto = input ? encodeURIComponent(input.value.trim()) : '';
    let categoria = cat ? encodeURIComponent(cat.value) : '';
    let provincia = prov ? encodeURIComponent(prov.value) : '';

    fetch(`buscar-donaciones.php?buscar=${texto}&categoria=${categoria}&provincia=${provincia}`)
        .then(response => response.json())
        .then(donaciones => {
            let html = "";

            for (let i = 0; i < donaciones.length; i++) {
                let d = donaciones[i];

                
                let fotoUrl = d.fotografia ? (d.fotografia.startsWith('http') ? d.fotografia : `../${d.fotografia}`) : '';
                let fotoHtml = fotoUrl !== ''
                    ? `<img src="${escapar(fotoUrl)}" alt="${escapar(d.titulo)}" class="card-donacion-img" style="height: 190px; width:100%; object-fit: cover;">`
                    : `<div class="card-donacion-img sin-foto text-center py-5 bg-light fs-1">📦</div>`;

                let descripcion = d.descripcion;
                if (descripcion.length > 85) {
                    descripcion = descripcion.substring(0, 85) + '...';
                }

                let etiquetaSolicitada = '';
                if (d.estado === 'Solicitada') {
                    etiquetaSolicitada = ' <span class="badge bg-warning text-dark">Con solicitudes</span>';
                }

                html +=
                    '<div class="col-12 col-sm-6 col-lg-4 col-xl-4">' +
                        '<article class="card h-100 card-donacion shadow-sm rounded-3 overflow-hidden border-0">' +
                            fotoHtml +
                            '<div class="card-body d-flex flex-column">' +
                                '<div class="mb-2"><span class="badge bg-success">' + escapar(d.categoria) + '</span>' + etiquetaSolicitada +'</div>' +
                                '<h2 class="h5 card-title fw-bold text-dark mb-2">' + escapar(d.titulo) + '</h2>' +
                                '<p class="small text-muted flex-grow-1">' + escapar(descripcion) + '</p>' +
                                '<p class="small text-secondary mb-3 border-top pt-2">📍 ' + escapar(d.provincia) + ' &bull; Cantidad: <strong>' + escapar(d.cantidad) + '</strong></p>' +
                                '<a href="detalle-donacion.php?id=' + d.id + '" class="btn btn-outline-success btn-sm w-100 fw-semibold">Ver Detalle</a>' +
                            '</div>' +
                        '</article>' +
                    '</div>';
            }

            if (html === "") {
                html =
                    '<div class="col-12 text-center py-5">' +
                        '<p class="text-muted fs-5">No se encontraron donaciones disponibles con los filtros seleccionados.</p>' +
                    '</div>';
            }

            document.getElementById("gridDonaciones").innerHTML = html;
        })
        .catch(error => console.error("Error al cargar donaciones con fetch:", error));
}

function limpiarFiltros() {
    if (document.getElementById("inputBuscar")) document.getElementById("inputBuscar").value = "";
    if (document.getElementById("selectCategoria")) document.getElementById("selectCategoria").value = "";
    if (document.getElementById("selectProvincia")) document.getElementById("selectProvincia").value = "";
    mostrarCatalogo();
}