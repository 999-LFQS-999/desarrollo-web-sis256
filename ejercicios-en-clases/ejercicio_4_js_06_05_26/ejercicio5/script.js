let Eseleccionado;
let elementoAnterior;

function seleccionar(id) {
    // quitar resaltado del anterior
    if (elementoAnterior) {
        elementoAnterior.classList.remove("seleccionado-borde");
    }

    Eseleccionado = id;
    elemento = document.getElementById(id);
    elemento.classList.add("seleccionado-borde");
    elementoAnterior = elemento;

    document.getElementById("infoSeleccionado").textContent = 'Elemento seleccionado: "' + elemento.textContent + '"';
}

function cambiandoColor() {
    if (!Eseleccionado) {
        alert("Primero selecciona un elemento de la lista");
        return;
    }
    entrada = document.getElementById("nuevoColor").value;
    lista = document.getElementById(Eseleccionado);
    lista.style.backgroundColor = entrada;
}
