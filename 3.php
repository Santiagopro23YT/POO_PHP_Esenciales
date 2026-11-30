<?php
/* Calcular el área de un rectángulo. */
class Rectangulo {
    public $base = 10;
    public $altura = 5;

    public function calcular() {
        echo $this->base * $this->altura;
    }
}

$rectangulo = new Rectangulo();
$rectangulo->calcular();
?>