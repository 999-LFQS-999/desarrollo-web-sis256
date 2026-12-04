<?php
  $filas    = $_GET['filas'];
  $columnas = $_GET['columnas'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Tabla de Multiplicar</title>
</head>
<body>

  <h2>Tabla de multiplicar: <?php echo $filas; ?> filas x <?php echo $columnas; ?> columnas</h2>

  <table border="1" cellpadding="8">
    <?php

      for ($i = 0; $i <= $filas; $i++) {

        echo "<tr>";
        for ($j = 0; $j <= $columnas; $j++) {

          if ($i == 0 && $j == 0) {
            echo "<td style='background:gray;'></td>";

          } elseif ($i == 0) {
            echo "<td style='background:gray; font-weight:bold;'>$j</td>";

          } elseif ($j == 0) {
            echo "<td style='background:gray; font-weight:bold;'>$i</td>";

          } else {
            $producto = $i * $j;
            echo "<td>$producto</td>";
          }

        }

        echo "</tr>";
      }

    ?>
  </table>

  <br>
  <a href="formulario.html">Volver</a>

</body>
</html>
