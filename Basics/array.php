<?php


// array de tipo indexado
$frutas = ["caña", "naranja", "pera"];

// se agrega un nuevo elemento dentro del array
$frutas[] = "datil";

// el foreach es un for pero para arreglos
foreach ($frutas as $fruta) {
    echo " $fruta;";
}



// array asociativo

$cerveza = [
    "name" => "tecate",
    "alcohol" => "4.0",
    "country" => "Mexico"
];

// foreach para arreglos de clave => valor
foreach ($cerveza as $key => $cer) {
    echo $key . " => " . $cer . "; ";
}

//array asociativo multidimencional

$animales = [
    [
        "nombre" => "koala",
        "pais" => "australia",
        "tipo" => "mamifero"
    ],
    [
        "nombre" => "ajolote",
        "pais" => "mexico",
        "tipo" => "anfibio"
    ],
    [
        "nombre" => "carpincho",
        "pais" => "varios paises (sudamerica)",
        "tipo" => "mamifero"
    ]
];

echo $animales[2]["nombre"];

foreach ($animales as $animal) {
    foreach ($animal as $key => $value) {
        echo "<br>";
        echo $key . " => " . $value . "<br>";
        echo "<br>";
        echo "------------------------";
    }
}

echo "<br>";
// funciones de array (built in)

$juegos = [
    "Banjo kazooie",
    "Bioshiock 2",
    "Far Cry 3",
];

$juegos2 = [
    "Banjo tooie",
    "Bioshiock 3",
    "Far Cry 4",
];

// cuenta el numero de elemntos del array
echo count($juegos);

echo "<br>";

// imprime el contenido del array
echo print_r($juegos);

echo "<br>";

// añade un nuevo elemento al final del array
array_push($juegos, "the legend of zelda twilight princess");
echo print_r($juegos);

echo "<br>";

// elemina el ultimo elemento del array
array_pop($juegos);
echo print_r($juegos);

echo "<br>";

// muestra si esxite el elemento

if (in_array("borderlans 2", $juegos)) {
    echo "existe";
} else {
    echo "no existe";
}

// esta funcion te permite convinar los arrays
$juegosMixed = array_merge($juegos, $juegos2);
echo print_r($juegosMixed);
