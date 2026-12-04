cantEstudiantes = 0;

function agregarEstudiante() {
    nombre = document.getElementById("nombre").value;
    edad = document.getElementById("edad").value;
    carrera = document.getElementById("carrera").value;

    if (nombre == "" || edad == "" || carrera == "") {
        alert("Por favor complete todos los campos");
        return;
    }

    tabla = document.getElementById("miTabla");

    fila = document.createElement("tr");

    celdaNombre = document.createElement("td");
    celdaNombre.textContent = nombre;

    celdaEdad = document.createElement("td");
    celdaEdad.textContent = edad;

    celdaCarrera = document.createElement("td");
    celdaCarrera.textContent = carrera;

    // resaltar si es mayor de 25
    if (parseInt(edad) > 25) {
        fila.classList.add("resaltado");
    }

    celdaAccion = document.createElement("td");
    btnEliminar = document.createElement("button");
    btnEliminar.textContent = "Eliminar";
    btnEliminar.className = "btnEliminar";
    btnEliminar.onclick = function() {
        this.parentElement.parentElement.remove();
        cantEstudiantes -= 1;
        actualizarTotal();
    };

    celdaAccion.appendChild(btnEliminar);

    fila.appendChild(celdaNombre);
    fila.appendChild(celdaEdad);
    fila.appendChild(celdaCarrera);
    fila.appendChild(celdaAccion);

    tabla.appendChild(fila);

    cantEstudiantes += 1;
    actualizarTotal();

    // limpiar campos
    document.getElementById("nombre").value = "";
    document.getElementById("edad").value = "";
    document.getElementById("carrera").value = "";
}

function actualizarTotal() {
    document.getElementById("total").textContent = "Total estudiantes registrados: " + cantEstudiantes;
}
