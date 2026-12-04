<?php
  $cadena = $_GET['cadena'];

  $tiene_script = strpos(strtoupper($cadena), 'SCRIPT');
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - Cadena</title>
</head>
<body>

  <h2>Resultado</h2>

  <p>Cadena ingresada: <strong><?php echo $cadena; ?></strong></p>

  <?php
    if ($tiene_script !== false) {

      echo "<p style='color:red;'>⚠ La cadena tiene la palabra SCRIPT</p>";

      $cadena_limpia = str_ireplace('SCRIPT', '', $cadena);

      echo "<p>Cadena sin SCRIPT: <strong>" . $cadena_limpia . "</strong></p>";

    } else {
      echo "<p style='color:green;'>✓ La cadena NO contiene la palabra SCRIPT</p>";
    }
  ?>

  <br>
  <a href="formulario.html">Volver</a>

</body>
</html>
