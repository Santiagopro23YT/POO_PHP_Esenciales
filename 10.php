<?php
/* Incrementar el valor de un atributo mediante un método. */
class Contador {
    public $valor = 0;

    public function aumentar() {
        $this->valor++;
        echo $this->valor . "<br>";
    }
}

$contador = new Contador();
$contador->aumentar();
$contador->aumentar();
$contador->aumentar();
?>