<?php
    namespace App\Trait;

trait TecnicasSimples {

    public function AumentarVelocidad(){
        return $this->getNombre() ."Aumentando velocidad...";
    }
    public function AumentarKi(){
        return $this->getNombre() ."Aumentando ki...";
    }
}