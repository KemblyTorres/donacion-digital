// util.js - Funciones comunes que usan todas las páginas

function escapar(texto) {

    if (texto === null || texto === undefined) {
        return "";
    }

    let div = document.createElement("div");
    div.textContent = texto;
    return div.innerHTML;
}


// Hace un fetch al servidor y devuelve la respuesta en JSON.
async function pedir(url, datos) {

    let opciones = {};

    if (datos) {
        opciones = { method: "POST", body: datos };
    }

    let respuesta = await fetch(url, opciones);
    let json = await respuesta.json();

    // si la sesión se venció, se manda al login
    if (json.sesion === false) {
        window.location.href = "login.php?aviso=sesion";
    }

    return json;
}


function mostrarMensaje(tipo, texto) {

    let caja = document.getElementById("mensaje");

    if (!caja) {
        return;
    }

    caja.className = "alert alert-" + tipo;
    caja.textContent = texto;
    caja.style.display = "block";
}


function rutaFoto(foto) {

    if (foto) {
        return "../uploads/" + foto;
    }

    return "../img/sin-foto.svg";
}