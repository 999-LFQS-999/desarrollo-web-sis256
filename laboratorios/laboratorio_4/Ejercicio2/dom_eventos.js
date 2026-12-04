// dom_eventos.js
var colores = ['#FFEAA7', '#DFE6E9', '#B2BEFF'];
var colorIdx = 0, contador = 0;

// Tipo 1: función externa llamada desde onclick
function cambiarColor() {
    colorIdx = (colorIdx + 1) % colores.length;
    document.getElementById('panel').style.backgroundColor = colores[colorIdx];
    contador++;
    document.getElementById('cont').innerHTML = 'Clics: ' + contador;
}

// Tipo 2: manejador semántico (asignado desde JS)
function agregarParrafo() {
    var txt = document.getElementById('txtInput').value;
    if (txt.trim() === '') { alert('Escribe algo'); return; }
    var p = document.createElement('p');
    p.textContent = txt;
    p.setAttribute('class', 'item-dinamico');
    document.getElementById('lista').appendChild(p);
    document.getElementById('txtInput').value = '';
}

function eliminarUltimo() {
    var lista = document.getElementById('lista');
    var items = lista.querySelectorAll('.item-dinamico');
    if (items.length > 0)
        lista.removeChild(items[items.length - 1]);
}

// Tipo 3: addEventListener (después de cargar el DOM)
window.onload = function () {
    document.getElementById('b2').onclick = agregarParrafo;
    document.getElementById('b3').onclick = eliminarUltimo;

    document.getElementById('miImagen').addEventListener('mouseover', function () {
        this.style.border = '3px solid #C8420A';
        document.getElementById('hover-label').style.visibility = 'visible';
    });
    document.getElementById('miImagen').addEventListener('mouseout', function () {
        this.style.border = 'none';
        document.getElementById('hover-label').style.visibility = 'hidden';
    });
};