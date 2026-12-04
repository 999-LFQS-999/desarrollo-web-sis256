<!DOCTYPE html>
<html>
<head>
    <title>Cruce simple</title>
    <style>
        td {
            width: 40px;
            height: 40px;
            border: 1px solid black;
            text-align: center;
        }
        .azul {
            background: lightblue;
        }
    </style>
</head>
<body>

<?php
$cadena1 = $_GET["cadena1"];
$cadena2 = $_GET["cadena2"];

$pos1 = -1;
$pos2 = -1;

// Buscar letra en común
for ($i = 0; $i < strlen($cadena1); $i++) {
    for ($j = 0; $j < strlen($cadena2); $j++) {
        if (strtolower($cadena1[$i]) == strtolower($cadena2[$j])) {
            $pos1 = $i;
            $pos2 = $j;
            break 2;
        }
    }
}

// Si no hay coincidencia
if ($pos1 == -1) {
    echo "No hay letras iguales";
} else {

    echo "<table>";

    for ($i = 0; $i < strlen($cadena2); $i++) {
        echo "<tr>";

        for ($j = 0; $j < strlen($cadena1); $j++) {

            if ($i == $pos2) {
                echo "<td class='azul'>" . $cadena1[$j] . "</td>";
            } elseif ($j == $pos1) {
                echo "<td class='azul'>" . $cadena2[$i] . "</td>";
            } else {
                echo "<td></td>";
            }

        }

        echo "</tr>";
    }

    echo "</table>";
}
?>

</body>
</html>