<?php
/* Mostrar un saludo mediante un método. */
class Saludo {
    public function mostrar() {
        echo "Hola mundo";
    }
}

$objeto = new Saludo();
$objeto->mostrar();
?>