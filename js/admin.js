// admin.js - Panel del administrador

let categoriaPendiente = 0;

ocultarMensaje();

// el mensaje se oculta solo despues de 5 segundos
function ocultarMensaje() {
    setTimeout(function () {
        document.getElementById("mensaje").style.display = "none";
    }, 5000);
}

function marcarMenu(id) {
    let menus = ["menuDashboard", "menuUsuarios", "menuCategorias", "menuDonaciones", "menuSolicitudes"];

    for (let i = 0; i < menus.length; i++) {
        document.getElementById(menus[i]).classList.remove("activo");
    }

    document.getElementById(id).classList.add("activo");
}

// si salio bien se recarga la pagina, que muestra el mensaje guardado en la sesion
function revisarRespuesta(json) {
    if (json.ok) {
        window.location.reload();
    } else {
        mostrarMensaje("danger", json.mensaje);
        document.getElementById("mensaje").classList.add("mensaje-fijo");
        ocultarMensaje();
    }
}

function cambiarEstadoUsuario(id) {
    let datos = new FormData();
    datos.append("id", id);

    pedir("../php/admin/cambiar-estado.php", datos).then(json => revisarRespuesta(json));
}

function agregarCategoria() {
    let campo = document.getElementById("nombreCategoria");
    let error = document.getElementById("errorCategoria");
    let nombre = campo.value.trim();

    if (nombre == "") {
        error.textContent = "Escriba el nombre de la categoría.";
        campo.className = "form-control input-error";
        return;
    }

    error.textContent = "";
    campo.className = "form-control";

    let datos = new FormData();
    datos.append("nombre", nombre);

    pedir("../php/admin/agregar-categoria.php", datos).then(json => {
        if (json.ok) {
            window.location.reload();
        } else {
            error.textContent = json.mensaje;
            campo.className = "form-control input-error";
        }
    });
}

function prepararEliminarCategoria(id, boton) {
    categoriaPendiente = id;
    document.getElementById("modalTexto").innerHTML =
        "Está a punto de eliminar <strong>" + escapar(boton.getAttribute("data-nombre")) + "</strong>. Esta acción no se puede deshacer.";
}

function eliminarCategoria() {
    let datos = new FormData();
    datos.append("id", categoriaPendiente);

    pedir("../php/admin/eliminar-categoria.php", datos).then(json => revisarRespuesta(json));
}
