<?php
/* Convertir grados Celsius a Fahrenheit. */ 
class Temperatura {
    public $celsius = 30;

    public function convertir() {
        echo ($this->celsius * 9 / 5) + 32;
    }
}

$temperatura = new Temperatura();
$temperatura->convertir();
?>