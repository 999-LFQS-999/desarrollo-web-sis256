<?php

$titulo = $_POST['titulo'];
$idtiporeceta = $_POST['idtiporeceta'];
echo $idtiporeceta;
$preparacion = $_POST['preparacion'];
$nuevo = "";
if (isset($_FILES['fotografia']['name']) && $_FILES['fotografia']['name'] != '') {
    $nombre_original = $_FILES['fotografia']['name'];
    $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
    $nuevo = uniqid() . '.' . $extension;
    move_uploaded_file($_FILES['fotografia']['tmp_name'], "images/" . $nuevo);
}

include('conexion.php');
$sql = "insert into recetas (fotografia,titulo,idtiporeceta,preparacion)
values (?,?,?,?)";
$stmt = $con->prepare($sql);
$stmt->bind_param(
    "ssss",
    $nuevo,
    $titulo,
    $idtiporeceta,
    $preparacion,
);
if ($stmt->execute()) {
    echo "registro exitoso";
}
?>