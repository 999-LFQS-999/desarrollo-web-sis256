<?php
  $n = $_GET['n'];

  $dias = array('Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo');
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Día seleccionado</title>
</head>
<body>

  <h2>Día correspondiente al número <?php echo $n; ?></h2>

  <select>
    <?php
      for ($i = 0; $i < 7; $i++) {

        if ($i + 1 == $n) {
          echo "<option selected>" . $dias[$i] . "</option>";
        } else {
          echo "<option>" . $dias[$i] . "</option>";
        }

      }
    ?>
  </select>

  <br><br>
  <a href="formulario.html">Volver</a>

</body>
</html>
