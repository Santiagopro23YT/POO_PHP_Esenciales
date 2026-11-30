<?php
/* Mostrar el nombre y la edad de una persona. */
class Persona {
    public $nombre = "Carlos";
    public $edad = 20;

    public function mostrar() {
        echo $this->nombre . " tiene " . $this->edad . " años";
    }
}

$persona = new Persona();
$persona->mostrar();
?>