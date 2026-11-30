<?php
/* Mostrar la tabla de multiplicar de un número. */
class Tabla {
    public $numero = 5;

    public function mostrar() {
        for ($i = 1; $i <= 10; $i++) {
            echo $this->numero * $i;
            echo "<br>";
        }
    }
}

$tabla = new Tabla();
$tabla->mostrar();
?>