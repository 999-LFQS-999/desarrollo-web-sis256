<?php
  $n = $_GET['n'];

  if ($n % 2 == 0) {
    $resultado = "PAR";
  } else {
    $resultado = "IMPAR";
  }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - Par o Impar</title>
</head>
<body>

  <h2>Resultado</h2>
  <p>El número <strong><?php echo $n; ?></strong> es <strong><?php echo $resultado; ?></strong>.</p>

  <a href="formulario.html">Volver</a>

</body>
</html>
