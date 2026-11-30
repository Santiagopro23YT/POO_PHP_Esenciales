<?php
/* Determinar si una persona es mayor de edad. */
class Usuario {
    public $edad = 20;

    public function verificar() {
        if ($this->edad >= 18) {
            echo "Mayor de edad";
        } else {
            echo "Menor de edad";
        }
    }
}

$usuario = new Usuario();
$usuario->verificar();
?>