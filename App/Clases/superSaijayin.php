<?php
namespace App\Clases;

require_once 'saijayin.php';


class SuperSaijayin extends Saijayin {
    public string $clase = "Super Saijayin";

    public function Transformacion(){

        if($this->getNivel() >= 1500){
            $texto = $this->getNombre() . " se ha transformado en " . $this->clase;
        } else {
            $texto = $this->getNombre() . " no puede transformarse en " . $this->clase;
        }
        return $texto;
    }

}