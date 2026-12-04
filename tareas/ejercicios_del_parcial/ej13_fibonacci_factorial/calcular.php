<?php
  require 'funciones.php'; 

  $n  = $_GET['n'];
  $op = $_GET['op']; 

  if ($op == 'fibonacci') {
    $resultado = fibonacci($n);
    $titulo    = "Fibonacci de $n";

  } elseif ($op == 'factorial') {
    $resultado = factorial($n);
    $titulo    = "Factorial de $n";

  } else {
    $resultado = 'Operación desconocida';
    $titulo    = 'Error';
  }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - <?php echo $titulo; ?></title>
</head>
<body>

  <h2><?php echo $titulo; ?></h2>
  <p>Resultado: <strong><?php echo $resultado; ?></strong></p>

  <br>
  <a href="opciones.php?n=<?php echo $n; ?>"> Volver a opciones</a>

</body>
</html>
