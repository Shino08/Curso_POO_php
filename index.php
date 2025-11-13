<?php

require_once "autoload.php";

use App\Clases\Saijayin;
use App\Clases\superSaijayin;
use App\Otras\Saijayin as OtrasSaijayin;

$goku = new Saijayin("Goku", 1000, "Saijayin");
echo $goku->AumentarKi();
echo "<br>";

// echo "<br>";
// echo $gohan->Transformacion();
// echo "<br>";
// echo $gohan::MostrarCabello();