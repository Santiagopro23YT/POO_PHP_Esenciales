<?php
/* Cambiar el estado de una lámpara. */
class Lampara {
    public $estado = "Apagada";

    public function encender() {
        $this->estado = "Encendida";
        echo $this->estado;
    }
}

$lampara = new Lampara();
$lampara->encender();
?>