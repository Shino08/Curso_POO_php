<?php

    namespace App\Clases;

    use App\Trait\TecnicasEspeciales;
    use App\Trait\TecnicasSimples;

class Saijayin
{
    use TecnicasSimples, TecnicasEspeciales;
    public string $clase = "Saijayin";
    private string $nombre;
    private int $nivelPoder;

    public static $cabello = "Negro";

    public function __construct($nombre, $nivelPoder, $clase)
    {
        $this->nombre = $nombre;
        $this->nivelPoder = $nivelPoder;
        $this->clase = $clase;
    }

    public static function MostrarCabello()
    {
        return "Tengo el cabello de color " . self::$cabello;
    }

    protected function Saludar($texto)
    {
        return $texto . $this->nombre;
    }

    public function NivelDePoder()
    {
        return $this->nombre . " tiene un nivel de poder de " . $this->nivelPoder . " siendo un " . $this->clase;
    }

    public function getNombre()
    {
        return $this->nombre;
    }
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    public function getNivel()
    {
        return $this->nivelPoder;
    }
    public function setNivel($nivel)
    {
        $this->nivelPoder = $nivel;
    }

}