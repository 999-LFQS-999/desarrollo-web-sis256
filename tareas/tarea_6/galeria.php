<?php
include 'conexion.php';

$sql = "SELECT r.id, r.fotografia, r.titulo, r.preparacion, t.tiporeceta 
        FROM recetas r 
        JOIN tiporeceta t ON r.idtiporeceta = t.id";
$resultado = mysqli_query($con, $sql);

$ingredientes_posibles = [
    "Sal", "Pimienta", "Aceite de oliva", "Ajo", "Cebolla",
    "Tomate", "Laurel", "Orégano", "Limón", "Mantequilla",
    "Harina", "Azúcar", "Leche", "Huevo", "Perejil"
];

echo '<div style="display:grid; grid-template-columns: repeat(3,1fr); gap:10px;">';

while ($receta = mysqli_fetch_array($resultado)) {
    $foto = "images/" . $receta['fotografia'];
    $id   = $receta['id'];
    $titulo = htmlspecialchars($receta['titulo']);
    $tipo   = htmlspecialchars($receta['tiporeceta']);
    $prep   = htmlspecialchars($receta['preparacion']);

    // 5 ingredientes ficticios aleatorios
    $claves = array_rand($ingredientes_posibles, 5);
    $lista_ing = "";
    foreach ($claves as $k) {
        $lista_ing .= "<li>" . $ingredientes_posibles[$k] . "</li>";
    }

    echo "
    <div style='text-align:center; cursor:pointer;'
         onclick=\"abrirModal(
            '{$foto}',
            '{$titulo}',
            '{$tipo}',
            '{$prep}',
            '<ul>{$lista_ing}</ul>'
         )\">
        <img src='{$foto}' width='80' height='80' style='object-fit:cover; border-radius:5px;'>
        <p style='font-size:12px; margin:4px 0;'>{$titulo}</p>
    </div>
    ";
}

echo '</div>';

echo '
<div id="modal-galeria" style="display:none; position:fixed; top:0; left:0;
     width:100%; height:100%; background:rgba(0,0,0,0.6);
     justify-content:center; align-items:center; z-index:999;">
  <div style="background:white; padding:20px; border-radius:8px; max-width:400px; width:90%;">
    <img id="mg-foto" src="" width="300" height="300" style="object-fit:cover; display:block; margin:0 auto;">
    <h3 id="mg-titulo"></h3>
    <p><strong>Tipo:</strong> <span id="mg-tipo"></span></p>
    <p><strong>Preparación:</strong> <span id="mg-prep"></span></p>
    <p><strong>Ingredientes:</strong></p>
    <div id="mg-ing"></div>
    <button onclick="cerrarModalGaleria()"
            style="margin-top:10px; padding:8px 16px; background:#1a73e8;
                   color:white; border:none; border-radius:5px; cursor:pointer;">
      Cerrar
    </button>
  </div>
</div>

<script>
function abrirModal(foto, titulo, tipo, prep, ingredientes) {
    document.getElementById("mg-foto").src   = foto;
    document.getElementById("mg-titulo").textContent = titulo;
    document.getElementById("mg-tipo").textContent   = tipo;
    document.getElementById("mg-prep").textContent   = prep;
    document.getElementById("mg-ing").innerHTML      = ingredientes;
    document.getElementById("modal-galeria").style.display = "flex";
}
function cerrarModalGaleria() {
    document.getElementById("modal-galeria").style.display = "none";
}
</script>
';
?>