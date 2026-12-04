<?php
class Cola {

  public $tipo;

  public function __construct($tipo) {
    $this->tipo = $tipo;

    if (session_status() == PHP_SESSION_NONE) {
      session_start();
    }

    if (!isset($_SESSION['cola'])) {
      $_SESSION['cola'] = array();
    }
  }

  public function insertardelante($valor) {
    array_unshift($_SESSION['cola'], $valor); 
  }

  public function insertardetras($valor) {
    array_push($_SESSION['cola'], $valor);   
  }

  public function eliminar() {
    if (count($_SESSION['cola']) > 0) {
      array_shift($_SESSION['cola']);        
    }
  }

  public function mostrar() {
    if (count($_SESSION['cola']) == 0) {
      echo "<p>La cola está vacía.</p>";
    } else {
      echo "<p>Elementos en la cola (tipo: " . $this->tipo . "):</p>";
      echo "<ol>";
      foreach ($_SESSION['cola'] as $elemento) {
        echo "<li>" . $elemento . "</li>";
      }
      echo "</ol>";
    }
  }

}
?>
