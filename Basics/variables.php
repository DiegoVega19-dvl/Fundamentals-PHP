<?php

echo "hola mundo";


// VARIABLES
// php es de tipado dinamico y debil, es sensible a mayusculas
// puedes poner lo que sea sin la necesidad de declarar el tipo xd.
$name = "juan";
$age = 25;
$peso = 15 + 5;
$continuar = true;
$empty = null;
$arreglo = [];

//casteo

$cast = "25";
$cast = (int)"25";

echo gettype($cast);

// tipos de Int

$a = 1123;
$a = 0123; // se convirte en octal agregandole un 0 al principio
//$a = 0o123; // tambien es octal pero en php 8.1
$a = 0x1A; // hexadecimal se declara con un 0 y una x al principio
$a = 0b1111111; // los numeros binarios empiezan con un 0 y una b



// constantes globales
define('PIKACHU_URL', 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.seekpng.com%2Fpng%2Fdetail%2F149-1491636_fat-pikachu-original-pikachu.png&f=1&nofb=1&ipt=c269013ee7da9438c3a6128e2afceb4d7acb320b3a23298f8d3efbaec8a56683');

// contantes locales
const IVA = 16;

// las constantes no funcionan en tiempo de ejecucion xd

$furtas = ["manzana", "platano", "sandia"];


echo ($peso);

$pokemons = [
    "pikachu" => "electrico",
    "charmander" => "fuego",
    "squirtle" => "agua",
    "bulbasaur" => "planta",
];


echo ($pokemons["pikachu"]);



?>

<ul>
    <?php foreach ($furtas as $fruta) : ?>
        <li><?= $fruta ?></li>
    <?php endforeach; ?>
</ul>


<img src="<?= PIKACHU_URL ?>" alt="pikachu" width="200">