// donaciones.js - Validaciones del formulario de donaciones antes de enviarlo
// Lo usa pages/donaciones.php. Las mismas reglas se repiten en php/donaciones/guardar.php (el servidor siempre valida de nuevo)


// Validar: se llama desde el onsubmit del formulario; si devuelve false, el formulario no se envía
function validarDonacion() {

    limpiarErrores();

    let titulo = document.getElementById("titulo").value;
    let categoria = document.getElementById("categoria").value;
    let cantidad = document.getElementById("cantidad").value;
    let provincia = document.getElementById("provincia").value;
    let foto = document.getElementById("fotografia").files[0];   // Fotografía: el archivo elegido (undefined si no eligió)

    let valido = true;

    // Título: obligatorio y máximo 80 caracteres
    if (titulo === "") {
        document.getElementById("errorTitulo").innerHTML = "El título es obligatorio.";
        valido = false;
    } else if (titulo.length > 80) {
        document.getElementById("errorTitulo").innerHTML = "El título debe tener máximo 80 caracteres.";
        valido = false;
    }

    // Categoría: obligatoria
    if (categoria === "") {
        document.getElementById("errorCategoria").innerHTML = "Seleccione una categoría.";
        valido = false;
    }

    // Cantidad: obligatoria, número entre 1 y 999
    if (cantidad === "") {
        document.getElementById("errorCantidad").innerHTML = "La cantidad es obligatoria.";
        valido = false;
    } else if (isNaN(cantidad)) {
        document.getElementById("errorCantidad").innerHTML = "La cantidad debe ser un número.";
        valido = false;
    } else if (cantidad < 1 || cantidad > 999) {
        document.getElementById("errorCantidad").innerHTML = "La cantidad debe estar entre 1 y 999.";
        valido = false;
    }

    // Provincia: obligatoria
    if (provincia === "") {
        document.getElementById("errorProvincia").innerHTML = "Seleccione una provincia.";
        valido = false;
    }

    // Fotografía: es opcional, solo se revisa si eligió una
    if (foto !== undefined) {

        let nombre = foto.name.toLowerCase();

        if (nombre.endsWith(".jpg") === false && nombre.endsWith(".jpeg") === false && nombre.endsWith(".png") === false) {
            document.getElementById("errorFotografia").innerHTML = "La fotografía debe ser una imagen JPG o PNG.";
            valido = false;
        } else if (foto.size > 2 * 1024 * 1024) {   // 2 MB
            document.getElementById("errorFotografia").innerHTML = "La fotografía debe pesar máximo 2 MB.";
            valido = false;
        }
    }

    return valido;
}


// Limpiar: borra los mensajes de error antes de volver a validar
function limpiarErrores() {
    document.getElementById("errorTitulo").innerHTML = "";
    document.getElementById("errorCategoria").innerHTML = "";
    document.getElementById("errorCantidad").innerHTML = "";
    document.getElementById("errorProvincia").innerHTML = "";
    document.getElementById("errorFotografia").innerHTML = "";
}