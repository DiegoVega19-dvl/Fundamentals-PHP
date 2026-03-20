<?php


const API_URL = "https://whenisthenextmcufilm.com/api";

# llamado a una api con una sesion cURL
$ch = curl_init(API_URL);

# indicar que queremos recibir el resultado de la peticion y no mostrarla en panatalla
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

#ejecutamos y guardamos el resultado

$resultado = curl_exec($ch);

// alternativa seria utilizar file_get_content
// $resultado = file_get_contents(API_URL); // si solo quieres hacer un get de una api
$data = json_decode($resultado, true);

//curl_close($ch);
unset($ch);

//var_dump($data);

?>

<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>la proxima pelicula de marvel</title>
    <!-- Centered viewport -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
</head>

<main>
    <pre style="font-size: 8px; overflow:scroll; height: 250px">
        <?php var_dump($data) ?>
    </pre>
    <section>
        <img src="<?= $data["poster_url"] ?>" width="300" alt="poster de: " style="border-radius: 16px;">
    </section>

    <hgroup>
        <h3> <?= $data["title"]; ?> . se estrena en : <?= $data["days_until"]; ?> dias </h3>
        <p>fecha de estreno: <?= $data["release_date"];  ?> </p>
    </hgroup>
</main>