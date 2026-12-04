<?php
  $n = $_GET['n'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Elige operación</title>
</head>
<body>

  <h2>Número ingresado: <?php echo $n; ?></h2>
  <p>¿Qué deseas calcular?</p>

  <p><a href="calcular.php?n=<?php echo $n; ?>&op=fibonacci">Fibonacci de <?php echo $n; ?></a></p>
  <p><a href="calcular.php?n=<?php echo $n; ?>&op=factorial">Factorial de <?php echo $n; ?></a></p>

  <br>
  <a href="formulario.html">← Volver</a>

</body>
</html>
