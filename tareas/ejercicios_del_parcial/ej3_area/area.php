<?php
  $b = $_GET['b'];
  $h = $_GET['h'];

  $area = ($b * $h) / 2;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - Área</title>
</head>
<body>

  <h2>Resultado</h2>
  <p>Base: <?php echo $b; ?></p>
  <p>Altura: <?php echo $h; ?></p>
  <p><strong>Área = (<?php echo $b; ?> * <?php echo $h; ?>) / 2 = <?php echo $area; ?></strong></p>

  <br>
  <a href="formulario.html">Volver</a>

</body>
</html>
