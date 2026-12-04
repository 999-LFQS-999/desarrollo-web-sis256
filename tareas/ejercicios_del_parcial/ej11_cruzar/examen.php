<?php
class Examen {

  public $cadena1;
  public $cadena2;

  public function __construct($c1, $c2) {
    $this->cadena1 = strtoupper($c1); 
    $this->cadena2 = strtoupper($c2);
  }

  public function cruzar() {

    $letra_comun   = ''; 
    $pos_cadena1   = -1; 
    $pos_cadena2   = -1; 
     
    for ($i = 0; $i < strlen($this->cadena1); $i++) {

      $letra = $this->cadena1[$i];  

     
      $pos = strpos($this->cadena2, $letra);

      if ($pos !== false) {
        $letra_comun = $letra;
        $pos_cadena1 = $i;     
        $pos_cadena2 = $pos;  
        break;               
      }
    }

    if ($letra_comun == '') {
      echo "<p>No existen letras comunes</p>";
      return;
    }

    echo "<table>";

    for ($fila = 0; $fila < strlen($this->cadena2); $fila++) {

      echo "<tr>";

      if ($fila == $pos_cadena2) {
        for ($col = 0; $col < strlen($this->cadena1); $col++) {
          echo "<td>" . $this->cadena1[$col] . "</td>";
        }

      } else {
        for ($col = 0; $col < strlen($this->cadena1); $col++) {
          if ($col == $pos_cadena1) {
            echo "<td>" . $this->cadena2[$fila] . "</td>";
          } else {
            echo "<td>&nbsp;</td>"; 
          }
        }
      }

      echo "</tr>";
    }

    echo "</table>";
  }

}
?>
