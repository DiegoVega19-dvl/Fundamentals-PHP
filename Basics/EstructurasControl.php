<?php

$numUno = 10;
$numDos = 20;

// estructura if

if ($numUno == $numDos) {
    echo ("ambos numeros son iguales");
} elseif ($numUno > $numDos) {
    echo ("el numero uno es mayor");
} else {
    echo ("le numero dos es mayor");
}


// sentencia switch

$diaSemana = "Miercoles";

switch ($diaSemana) {
    case "Lunes":
        echo ("hoy es lunes");
        break;

    case "Martes":
        echo ("hoy es martes");
        break;

    case "Miercoles":
        echo ("hoy es miercoles");
        break;

    case "Jueves":
        echo ("hoy es jueves");
        break;

    case "Viernes":
        echo ("hoy es viernes");
        break;

    case "Sabado":
        echo ("hoy es sabado");
        break;

    case "Domingo":
        echo ("hoy es domingo");
        break;

    default;
}

// sentencia for

for ($i = 0; $i < 10; ++$i) {
    echo ($i);
}


// bucle while y do-while

$z = 100;

while ($z > 50) {
    echo ($z . "\n");
    $z--;
}

// sentencia do while | entre por lo menos una vez
$numero = 18;

do {
    echo "entra $numero <br>";
    $numero++;
} while ($numero < 10);

// sentencia foreach

$planetas = ["mercuerio", "venus", "tierra", "marte", "jupiter"];

foreach ($planetas as $key => $planeta) {
    echo (" " . $planeta);
}


// sentencia match funciona como un menu

$comida = "tacos";

$menu = match ($comida) {
    "pozole" => 'no hay tacos pozole :(',
    "tacos" => 'no hay tacos tacos :(',
    "menudo" => 'no hay tacos menudo :(',
    "tamales" => 'no hay tacos tamales :('
};

var_dump($menu);

// condicion ternaria

$age = 18;

//       condicion    si es verdadero           si es falso
$value = $age >= 18 ? "eres mayor de edad" : "eres menor de edad";
// y todo eso se asigna a una variable
echo $value;


// funciones

function hola($nombre)
{
    echo " hola $nombre";
}

// apartir de php 7, ya le podemos asginar un tipo de dato a las funciones
function suma(int $a, int $b, int $c): int // asignado este int se le dice que el return espera un int
{
    return $a + $b + $c;
}
// el nombre de la funciones no distingue entre mayusculas y minusculas, es algo muy de php
echo sUma(15, 10, 10);
