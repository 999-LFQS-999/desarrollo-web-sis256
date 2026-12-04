<?php
$operacion = isset($_POST['operacion']) ? $_POST['operacion'] : 'Suma';
$n = isset($_POST['n']) ? (int)$_POST['n'] : 5;
if ($n < 1) $n = 1;
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Tabla</title>
  <style>
    h2 { text-align: center; }
    th {
      background-color: #F79646;
      color: white;
      border: 1px solid #ccc;
    }
    td {
      padding: 0px 18px;
      border: 1px solid #ccc;
      text-align: center;
    }
    tr:nth-child(odd) td:first-child,
    tr:nth-child(even) td:first-child {
      background-color: #F79646;
      color: white;
      font-weight: bold;
    }
  </style>


</head>
<body>
  <h2>Tabla de <?= ($operacion) ?></h2>
  <table>
    <tr>
      <th></th>
      <?php for ($j = 1; $j <= $n; $j++): ?>
        <th><?= $j ?></th>
      <?php endfor; ?>
    </tr>
    <?php for ($i = 1; $i <= $n; $i++): ?>
    <tr>
      <td><?= $i ?></td>
      <?php for ($j = 1; $j <= $n; $j++): ?>
        <td><?php
          switch ($operacion) {
            case 'Suma':          echo $i + $j; break;
            case 'Resta':         echo $i - $j; break;
            case 'Multiplicacion': echo $i * $j; break;
            case 'Division':
              echo ($j != 0) ? round($i / $j, 2) : '∞';
              break;
          }
        ?></td>
      <?php endfor; ?>
    </tr>
    <?php endfor; ?>
  </table>
</body>
</html>