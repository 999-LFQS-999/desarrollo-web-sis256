<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla Intercalada</title>
    <style>
        .rojo {
            background-color: red;
        }
        .amarillo {
            background-color: yellow;
        }
        .verde {
            background-color: green;
        }
        td {
            width: 200px;
            height: 50px; 
            border: 1px solid black;
        }
        table {
            border-collapse: collapse;
        }
    </style>
</head>
<body>
<table>
<?php
$columna = $_GET["columna"];
$filas   = $_GET["fila"];

for ($i = 0; $i < $filas; $i++) {
    echo "<tr>";
    for ($j = 0; $j < $columna; $j++) { ?>
        <td class="<?php
            switch ($i % 3) {
                case 0: echo "rojo";     break; 
                case 1: echo "amarillo"; break;
                case 2: echo "verde";    break;
            }
        ?>"> &nbsp; </td>
    <?php }
    echo "</tr>";
}
?>
</table>
</body>
</html>