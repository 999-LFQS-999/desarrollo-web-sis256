<?php
  $nombre = $_GET['nombre'];
  $ciudad = $_GET['ciudad'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - Nombre y Ciudad</title>
</head>
<body>

  <h2>Resultado</h2>

  <p>Nombre: <strong><?php echo $nombre; ?></strong></p>
  <p>Ciudad: <span style="color:red;"><?php echo $ciudad; ?></span></p>

  <a href="formulario.html">Volver</a>

</body>
</html>
