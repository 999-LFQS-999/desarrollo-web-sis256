enlaces = document.querySelectorAll("a");

for (i = 0; i < enlaces.length; i++) {
    url = enlaces[i].getAttribute("href");

    parrafo = document.createElement("p");
    parrafo.textContent = "Este enlace te lleva a: " + url;
    parrafo.className = "info-enlace";

    enlaces[i].parentElement.insertBefore(parrafo, enlaces[i].nextSibling);
}
