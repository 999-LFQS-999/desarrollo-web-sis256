<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

$productos = [
    [
        //yo no iba llenar esto, le dijimos a la ia que lo llene
        "nombre" => "Laptop Lenovo",
        "categoria" => "Computadoras",
        "precio" => 750.00,
        "disponible" => true,
        "caracteristicas" => ["Procesador Intel i5", "8GB RAM", "512GB SSD"]
    ],
    [
        "nombre" => "Monitor Samsung 24",
        "categoria" => "Perifericos",
        "precio" => 210.00,
        "disponible" => true,
        "caracteristicas" => ["Resolucion Full HD", "Panel IPS", "HDMI y VGA"]
    ],
    [
        "nombre" => "Teclado Mecanico",
        "categoria" => "Perifericos",
        "precio" => 85.00,
        "disponible" => false,
        "caracteristicas" => ["Switches azules", "Retroiluminado", "USB"]
    ],
    [
        "nombre" => "Tablet Huawei",
        "categoria" => "Moviles",
        "precio" => 320.00,
        "disponible" => true,
        "caracteristicas" => ["Pantalla 10 pulgadas", "4GB RAM", "WiFi 5G"]
    ],
    [
        "nombre" => "Celular Xiaomi",
        "categoria" => "Moviles",
        "precio" => 430.00,
        "disponible" => false,
        "caracteristicas" => ["Camara 108MP", "Bateria 5000mAh", "Android 13"]
    ]
];

$total_inventario = 0;
$total_disponibles = 0;
$total_agotados = 0;

foreach ($productos as $producto) {
    $total_inventario += $producto["precio"];
    if ($producto["disponible"]) {
        $total_disponibles++;
    } else {
        $total_agotados++;
    }
}


$ordenados = $productos;
$n = count($ordenados);

for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($ordenados[$j]["precio"] > $ordenados[$j + 1]["precio"]) {
            $temp = $ordenados[$j];
            $ordenados[$j] = $ordenados[$j + 1];
            $ordenados[$j + 1] = $temp;
        }
    }
}

                          $categoria_filtro = "Perifericos";
?>

  <h1> Catálogo ordenado por precio de menor a mayor </h1>

  <?php foreach ($ordenados as $producto): ?>

    <p>
        <strong>Nombre:</strong> <?php echo $producto["nombre"]; ?> <br>
        <strong>Categoria:</strong> <?php echo $producto["categoria"]; ?> <br>
        <strong>Precio:</strong> $<?php echo number_format($producto["precio"], 2); ?> <br>
        <strong>Disponibilidad:</strong>
        <strong style="color: <?php echo $producto["disponible"] ? "green" : "red"; ?>">
            <?php echo $producto["disponible"] ? "Disponible" : "Agotado"; ?><br>
        </strong>

        <strong>Caracteristicas:</strong>
         <ul>
        <?php foreach ($producto["caracteristicas"] as $caracteristica): ?>
          <li><?php echo $caracteristica; ?></li>
        <?php endforeach; ?>
        </ul>
    </p>

    <hr>

  <?php endforeach; ?>
  <h2>Resumen del inventario</h2>

  <p>Valor total del inventario: $<?php echo number_format($total_inventario, 2); ?></p>
  <p>Productos disponibles: <?php echo $total_disponibles; ?></p>
  <p>Productos agotados: <?php echo $total_agotados; ?></p>

  <h2>Productos de la categoria: <?php echo $categoria_filtro; ?></h2>

  <?php
  $encontrados = 0;
  foreach ($productos as $producto) {
         if ($producto["categoria"] == $categoria_filtro) {
            $encontrados++;
            echo "<p>";
            echo "<strong>Nombre:</strong> " . $producto["nombre"] . "<br>";
            echo "<strong>Precio:</strong> $" . number_format($producto["precio"], 2) . "<br>";
            echo "<strong>Disponibilidad:</strong>";
            echo '<strong style="color: ' . ($producto["disponible"] ? "green" : "red") . '">';
            echo $producto["disponible"] ? "Disponible" : "Agotado";
            echo '</strong><br>';
            echo "<strong>Caracteristicas:</strong><ul>";
            foreach ($producto["caracteristicas"] as $caracteristica) {
                echo "<li>" . $caracteristica . "</li>";
            }
            echo "</ul>";
            echo "</p><hr>";
      }
  }

  if ($encontrados == 0) {
      echo "<p>No se encontraron productos en esta categoria.</p>";
  }
  ?>

</body>
</html>