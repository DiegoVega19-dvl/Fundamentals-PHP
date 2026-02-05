<?php

$numUno = 10;
$numDos = 20;

// estructura if

if($numUno == $numDos){
    echo("ambos numeros son iguales");
}elseif($numUno > $numDos){
    echo("el numero uno es mayor");
}else{
    echo("le numero dos es mayor");
}


// sentencia switch

$diaSemana = "Miercoles";

switch($diaSemana){
    case "Lunes":
        echo("hoy es lunes");
        break;

    case "Martes":
        echo("hoy es martes");
        break;

    case "Miercoles":
        echo("hoy es miercoles");
        break;

    case "Jueves":
        echo("hoy es jueves");
        break;

    case "Viernes":
        echo("hoy es viernes");
        break;

    case "Sabado":
        echo("hoy es sabado");
        break;

    case "Domingo":
        echo("hoy es domingo");
        break;

    default;
    

}

// sentencia for

for($i=0; $i<10; ++$i){
    echo($i);
}


// bucle while y do-while

$z = 100;

while($z > 50){
    echo($z . "\n");
    $z--;
}

// sentencia foreach

$planetas = ["mercuerio", "venus", "tierra", "marte", "jupiter"];

foreach($planetas as $key => $planeta){
    echo(" " . $planeta);
}


// sentencia match

$comida = "tacos";

$menu = match($comida){
    "pozole" => 'no hay tacos pozole :(',
    "tacos" => 'no hay tacos tacos :(',
    "menudo" => 'no hay tacos menudo :(',
    "tamales" => 'no hay tacos tamales :('
};

var_dump($menu);







?>