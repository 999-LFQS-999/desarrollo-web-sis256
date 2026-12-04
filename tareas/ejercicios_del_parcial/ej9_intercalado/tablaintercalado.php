<?php
  $filas    = $_GET['filas'];
  $columnas = $_GET['columnas'];

  $colores = array('rojo', 'amarillo', 'verde');
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Tabla Intercalada</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>

  <h2>Tabla <?php echo $filas; ?> filas x <?php echo $columnas; ?> columnas</h2>

  <table>
    <?php
      for ($i = 0; $i < $filas; $i++) {

        $clase = $colores[$i % 3];

        echo "<tr>";

        for ($j = 0; $j < $columnas; $j++) {

          echo "<td class='$clase'></td>";
        }

        echo "</tr>";
      }
    ?>
  </table>

  <br>
  <a href="formulario.html">Volver</a>

</body>
</html>
