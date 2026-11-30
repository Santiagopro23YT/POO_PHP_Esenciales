<?php
/* Determinar si un número es par o impar. */
class Numero {
    public $valor = 8;

    public function verificar() {
        if ($this->valor % 2 == 0) {
            echo "Par";
        } else {
            echo "Impar";
        }
    }
}

$numero = new Numero();
$numero->verificar();
?>