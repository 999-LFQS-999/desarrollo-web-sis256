<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
<?php
$metodo = $_SERVER["REQUEST_METHOD"];
if ($metodo == "GET") {
    $datos = $_GET;
} else {
    $datos = $_POST;
}

$nombre = isset($datos["nombre"])? $datos["nombre"]: "";
$correo = isset($datos["correo"])? $datos["correo"]: "";
$carrera = isset($datos["carrera"])? $datos["carrera"]: "";
$semestre = isset($datos["semestre"])? $datos["semestre"]: "";
$turno = isset($datos["turno"])? $datos["turno"]: "";
$comentarios = isset($datos["comentarios"])? htmlspecialchars(trim($datos["comentarios"])): "";
$materias = isset($datos["materias"])? $datos["materias"]: [];

$errores = [];

if ($nombre == "") {
    $errores[] = "El nombre no puede estar vacio.";
}
if ((int)$semestre < 1 || (int)$semestre > 10) {
    $errores[] = "El semestre debe estar entre 1 y 10.";
}
?>
  
  <h1>Resultado del Registro</h1>
  <p>Metodo detectado: <?php echo $metodo; ?></p>

  <?php
  if (count($errores) > 0) {
      echo "<p>Errores encontrados:</p>";
      echo "<ul>";
      foreach ($errores as $error) {
          echo "<li><strong>" . $error . "</strong></li>";
      }
      echo "</ul>";
  } else {
      echo "<p>Datos recibidos y validados correctamente.</p>";
  }
  ?>

  <h2>Datos recibidos</h2>
  <table border=double>
    <tr>
      <th>Campo</th>
      <th>Valor</th>
    </tr>
    <tr>
      <td>Nombre completo</td>
      <td><?php echo $nombre; ?></td>
    </tr>
    <tr>
      <td>Correo electronico</td>
      <td><?php echo $correo; ?></td>
    </tr>
    <tr>
      <td>Carrera</td>
      <td><?php echo $carrera; ?></td>
    </tr>
    <tr>
      <td>Semestre</td>
      <td><?php echo $semestre; ?></td>
    </tr>
    <tr>
      <td>Turno</td>
      <td><?php echo $turno; ?></td>
    </tr>
    <tr>
      <td>Materias de interes</td>
      <td>
        <?php
        if (count($materias) > 0) {
            echo "<ul>";
            foreach ($materias as $materia) {
                echo "<li>" . htmlspecialchars($materia) . "</li>";
            }
            echo "</ul>";
        }
        ?>
      </td>
    </tr>
    <tr>
      <td>Comentarios</td>
      <td><?php echo $comentarios; ?></td>
    </tr>
  </table>


</body>
</html>