function cargarModal(abrir) {
	var contenedor;
	contenedor = document.getElementById('espacio-modal');

	fetch(abrir)
		.then(response => response.text())
		.then(data => {
			contenedor.innerHTML=data
			cargarTipos();
			document.getElementById('modal-crear').style.visibility="visible";
			});
	
}
function cargarContenido(abrir) {
	var contenedor;
	contenedor = document.getElementById('contenido');

	fetch(abrir)
		.then(response => response.text())
		.then(data => {
			contenedor.innerHTML=data
			});
	
}


function registrarReceta() {
	var contenedor;
	contenedor = document.getElementById('contenido');
	forminsertar= document.getElementById('form-receta');
	var datos = new FormData(forminsertar);
	fetch("create.php",
		{method:"POST",
		body:datos})
		.then(response => response.text())
		.then(data => {
			contenedor.innerHTML=data
			document.getElementById('modal-crear').style.visibility="hidden";
		});

	
}
function cargarEditar(id) {
	var contenedor;
	contenedor = document.getElementById('contenido');
	fetch('form-editar.php?id='+id)
		.then(response => response.text())
		.then(data => contenedor.innerHTML=data);
}
function update() {
var contenedor;
	contenedor = document.getElementById('contenido');
	formeditar= document.getElementById('form-editar');

	var datos = new FormData(formeditar);
	
	fetch("update.php",
		{method:"POST",
		body:datos})
		.then(response => response.text())
		.then(data => contenedor.innerHTML=data);
		
}

function cargarTipos(){
	var contenedor;
	contenedor = document.getElementById('idtiporeceta');
	fetch('tipos_receta.php')
		.then(response => response.text())
		.then(data => {
			tiposrecetas = JSON.parse(data);
		
			console.log(tiposrecetas);
			let html = ``;
			tiposrecetas.forEach(tiporeceta => {
				html += `
					<option value=${tiporeceta.id}>
					${tiporeceta.tiporeceta}
					</option>
				`;
			});
			contenedor.innerHTML = html;
		});
}
function aumentar() {
    var color = document.getElementById("color").value;
    var tema  = document.getElementById("tema").value;
    var contenedorColores = document.getElementById("contenedor-colores");
    var html = `<div style="background-color:${color}; height:80px; border-radius:6px;
                            display:flex; align-items:center; justify-content:center;
                            color:white; font-weight:bold; font-size:13px;
                            text-shadow: 1px 1px 2px rgba(0,0,0,0.6);">
                    ${tema}
                </div>`;
    contenedorColores.innerHTML += html;
}

function cargarPregunta1() {
    var contenedor = document.getElementById('contenido');
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'galeria.php', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            contenedor.innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}


function filtrarRecetas(tipo) {
    fetch('listar-recetas.php?tipo=' + tipo)
        .then(response => response.text())
        .then(data => {
            document.getElementById('tabla-recetas').innerHTML = data;
        });
}