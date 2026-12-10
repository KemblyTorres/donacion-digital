// recibidas.js - Solicitudes recibidas por el donante

let accionPendiente = "";
let idPendiente = 0;

ocultarMensaje();

// el mensaje se oculta solo despues de 5 segundos
function ocultarMensaje() {
    setTimeout(function () {
        document.getElementById("mensaje").style.display = "none";
    }, 5000);
}

// si salio bien se recarga la pagina, que muestra el mensaje guardado en la sesion
function enviar(url, id) {
    let datos = new FormData();
    datos.append("id", id);

    pedir(url, datos).then(json => {
        if (json.ok) {
            window.location.reload();
        } else {
            mostrarMensaje("danger", json.mensaje);
            document.getElementById("mensaje").classList.add("mensaje-fijo");
            ocultarMensaje();
        }
    });
}

function prepararModal(titulo, texto, boton, peligro) {
    document.getElementById("modalTitulo").textContent = titulo;
    document.getElementById("modalTexto").innerHTML = texto;
    document.getElementById("modalBoton").textContent = boton;

    if (peligro) {
        document.getElementById("modalIcono").className = "icono-dato icono-rojo mb-3";
        document.getElementById("modalIcono").textContent = "🗑️";
        document.getElementById("modalBoton").className = "btn btn-peligro flex-fill";
    } else {
        document.getElementById("modalIcono").className = "icono-dato icono-verde mb-3";
        document.getElementById("modalIcono").textContent = "✅";
        document.getElementById("modalBoton").className = "btn btn-donacion flex-fill";
    }
}

function aceptarSolicitud(id) {
    enviar("../php/recibidas/aceptar.php", id);
}

function prepararRechazo(id) {
    accionPendiente = "rechazar";
    idPendiente = id;
    prepararModal(
        "¿Rechazar solicitud?",
        "La organización verá la solicitud como <strong>Rechazada</strong>. Esta acción no se puede deshacer.",
        "Rechazar",
        true
    );
}

function prepararEntrega(id) {
    accionPendiente = "entregar";
    idPendiente = id;
    prepararModal(
        "¿Marcar como entregada?",
        "La donación quedará como <strong>Entregada</strong> y ya no se podrá editar.",
        "Confirmar entrega",
        false
    );
}

function confirmarAccion() {
    if (accionPendiente == "rechazar") {
        enviar("../php/recibidas/rechazar.php", idPendiente);
    } else if (accionPendiente == "entregar") {
        enviar("../php/recibidas/entregar.php", idPendiente);
    }
}
