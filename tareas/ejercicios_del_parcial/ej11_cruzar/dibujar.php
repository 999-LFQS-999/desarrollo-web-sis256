<?php
  require 'examen.php';

  $cadena1 = $_GET['cadena1'];
  $cadena2 = $_GET['cadena2'];

  $obj = new Examen($cadena1, $cadena2);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - Palabras Cruzadas</title>
  <style>

    table { border-collapse: collapse; font-family: monospace; font-size: 18px; }
    td    { padding: 4px 6px; text-align: center; }
  </style>
</head>
<body>

  <h2>Palabras Cruzadas</h2>
  <p>Cadena 1: <strong><?php echo strtoupper($cadena1); ?></strong></p>
  <p>Cadena 2: <strong><?php echo strtoupper($cadena2); ?></strong></p>
  <br>


  <?php $obj->cruzar(); ?>

  <br>
  <a href="pregunta3.html">Volver</a>

</body>
</html>
