<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h2>ParteA Procesador de Nombres</h2>

<form method="POST">
    <label>Ingresa nombres separados por comas:</label><br>
    <textarea name="nombres" rows="4" cols="50"></textarea><br>
    <input type="submit" name="enviar_nombres" value="Procesar">
</form>

<?php
if (isset($_POST["enviar_nombres"])) {
    $cadena = $_POST["nombres"];
    $partes = explode(",", $cadena);

    echo "<h3>Nombres procesados:</h3>";
    echo "<ol>";

    foreach ($partes as $parte) {
        $limpio = trim($parte);
        $capitalizado = ucwords(strtolower($limpio));
        echo "<li>" . htmlspecialchars($capitalizado) . "</li>";
    }

    echo "</ol>";
    echo "<p>Total de nombres procesados: " . count($partes) . "</p>";
}
?>



<h2>ParteB Tabla de Calificaciones</h2>

<?php
$estudiantes = [
    "Juan Alvarex" => [0,0,0,0],
    "Jose Maldonado" => [0,0,0,0],
    "Quispe Sullca Luis" => [5,5,5,5],
    "Ferreira Soliz" => [6,6,6,6],
    "Marco Antonio Soliz" => [10,10,10,10],
];

$promedios = [];
foreach ($estudiantes as $nombre => $califi) {
    $promedios[$nombre] = array_sum($califi) / count($califi);
}
$mejor = array_search(max($promedios), $promedios);
$peor  = array_search(min($promedios), $promedios);

?>

<table border="1" cellpadding="8">
    <tr>
        <th>Estudiante</th>
        <th>Califi 1</th>
        <th>Califi 2</th>
        <th>Califi 3</th>
        <th>Califi 4</th>
        <th>Promedio</th>
        <th>Estado</th>
    </tr>

    <?php foreach ($estudiantes as $nombre => $califi):
        $prom = $promedios[$nombre];

        if ($nombre === $mejor) {
            $color = "background-color: green;";
        } elseif ($nombre === $peor) {
            $color = "background-color: red;";
        } else {
            $color = "";
        }
    ?>
    <tr style="<?php echo $color; ?>">
        <td><?php echo $nombre; ?></td>
        <?php foreach ($califi as $c): ?>
        <td><?php echo $c; ?></td>
        <?php endforeach; ?>
        <td><?php echo number_format($prom, 2); ?></td>
        <td><?php echo $prom >= 6 ? "Aprobado" : "Reprobado"; ?></td>
    </tr>
  <?php endforeach; ?>

</table>



<h2>ParteC Buscador de Palabras</h2>

<form method="POST">
    <label>Texto:</label><br>
    <textarea name="texto" rows="6" cols="60"></textarea><br><br>
    <label>Palabra clave:</label><br>
    <input type="text" name="palabra"><br><br>
    <input type="submit" name="enviar" value="Buscar">
</form>

<?php
if (isset($_POST["enviar"])) {

    $texto   = $_POST["texto"];
    $palabra = trim($_POST["palabra"]);

    if (!empty($palabra)) {
            
    }
}

?>
</body>
</html>