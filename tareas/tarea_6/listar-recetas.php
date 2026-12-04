<?php
include 'conexion.php';

$soloTabla = isset($_GET['tipo']);

if (!$soloTabla) {
    $sqlTipos = "SELECT id, tiporeceta FROM tiporeceta";
    $resTipos = mysqli_query($con, $sqlTipos);
    echo '<label for="filtro-tipo"><strong>Filtrar por tipo:</strong></label> ';
    echo '<select id="filtro-tipo" onchange="filtrarRecetas(this.value)">';
    echo '<option value="0">Todos</option>';
    while ($t = mysqli_fetch_array($resTipos)) {
        echo "<option value='{$t['id']}'>{$t['tiporeceta']}</option>";
    }
    echo '</select>';
    echo '<div id="tabla-recetas"></div>';
    echo '<script>filtrarRecetas(0);</script>';
} else {
    $tipo = intval($_GET['tipo']);
    if ($tipo > 0) {
        $sql = "SELECT r.id, r.fotografia, r.titulo, t.tiporeceta, r.preparacion
                FROM recetas r JOIN tiporeceta t ON r.idtiporeceta = t.id
                WHERE r.idtiporeceta = $tipo";
    } else {
        $sql = "SELECT r.id, r.fotografia, r.titulo, t.tiporeceta, r.preparacion
                FROM recetas r JOIN tiporeceta t ON r.idtiporeceta = t.id";
    }
    $res = mysqli_query($con, $sql);

    echo '<table border="1" cellpadding="6" style="width:100%; border-collapse:collapse; margin-top:10px;">';
    echo '<tr style="background:#1a73e8; color:white;">
            <th>ID</th><th>Foto</th><th>Título</th><th>Tipo</th><th>Preparación</th>
          </tr>';
    while ($r = mysqli_fetch_array($res)) {
        $prep_corta = mb_substr($r['preparacion'], 0, 50) . '...';
        echo "<tr>
            <td>{$r['id']}</td>
            <td><img src='images/{$r['fotografia']}' width='60' height='60' style='object-fit:cover;'></td>
            <td>{$r['titulo']}</td>
            <td>{$r['tiporeceta']}</td>
            <td>{$prep_corta}</td>
          </tr>";
    }
    echo '</table>';
}
?>