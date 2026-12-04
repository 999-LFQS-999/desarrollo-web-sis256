<?php
  session_start();
  require 'cola.php';

  $cola = new Cola('Normal');

  $accion = isset($_GET['accion']) ? $_GET['accion'] : '';
  $valor  = isset($_GET['valor'])  ? $_GET['valor']  : '';

  if ($accion == 'insertar_frente' && $valor != '') {
    $cola->insertardelante($valor);

  } elseif ($accion == 'insertar_atras' && $valor != '') {
    $cola->insertardetras($valor);

  } elseif ($accion == 'eliminar') {
    $cola->eliminar();

  } elseif ($accion == 'limpiar') {
    $_SESSION['cola'] = array();
  }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 12 - Cola</title>
</head>
<body>

  <h2>Cola (tipo: Normal)</h2>

  <p>
    <form method="get" action="menu.php" style="display:inline;">
      <input type="hidden" name="accion" value="insertar_frente">
      Valor: <input type="text" name="valor" size="10">
      <input type="submit" value="Insertar al frente">
    </form>
  </p>

  <p>
    <form method="get" action="menu.php" style="display:inline;">
      <input type="hidden" name="accion" value="insertar_atras">
      Valor: <input type="text" name="valor" size="10">
      <input type="submit" value="Insertar atrás">
    </form>
  </p>

  <p>
    <a href="menu.php?accion=eliminar">Eliminar primero</a>
    &nbsp;&nbsp;
    <a href="menu.php?accion=limpiar">Limpiar cola</a>
  </p>

  <hr>

  <h3>Estado actual de la cola:</h3>
  <?php $cola->mostrar(); ?>

</body>
</html>
