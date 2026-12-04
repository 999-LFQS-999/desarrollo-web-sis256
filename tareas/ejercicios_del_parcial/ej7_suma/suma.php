<?php
  $n1   = $_GET['n1'];
  $n2   = $_GET['n2'];
  $suma = $n1 + $n2;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - Suma</title>
</head>
<body>

  <h2>Resultado</h2>

  <table border="1">
    <tr>
      <td style="background-color:green; color:white; padding:8px;"><?php echo $n1; ?></td>
      <td style="background-color:green; color:white; padding:8px;">+</td>
      <td style="background-color:green; color:white; padding:8px;"><?php echo $n2; ?></td>
      <td style="background-color:green; color:white; padding:8px;">=</td>
      <td style="background-color:green; color:white; padding:8px;"><?php echo $suma; ?></td>
    </tr>
  </table>

  <br>
  <a href="formulario.html">Volver</a>

</body>
</html>
