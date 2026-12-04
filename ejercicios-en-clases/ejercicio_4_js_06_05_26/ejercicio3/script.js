function cambiarModo() {
    fondo = document.body.style.backgroundColor;

    if (fondo == "black") {
        document.body.style.backgroundColor = "white";
        document.body.style.color = "black";
        document.getElementById("btnModo").textContent = "Modo Oscuro";
    } else {
        document.body.style.backgroundColor = "black";
        document.body.style.color = "white";
        document.getElementById("btnModo").textContent = "Modo Claro";
    }
}
