<?php
/* Mostrar los elementos de un arreglo. */
class Frutas {
    public $lista = ["Manzana", "Pera", "Mango"];

    public function mostrar() {
        foreach ($this->lista as $fruta) {
            echo $fruta . "<br>";
        }
    }
}

$frutas = new Frutas();
$frutas->mostrar();
?>