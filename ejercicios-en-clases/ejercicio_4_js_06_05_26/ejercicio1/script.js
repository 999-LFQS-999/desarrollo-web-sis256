tabla = document.getElementById("miTabla");

for (i = 0; i < 5; i++) {
    fila = document.createElement("tr");
    for (j = 0; j < 5; j++) {
        celda = document.createElement("td");
        celda.onclick = function() {
            color = document.getElementById("colorInput").value;
            this.style.backgroundColor = color;
        };
        fila.appendChild(celda);
    }
    tabla.appendChild(fila);
}
