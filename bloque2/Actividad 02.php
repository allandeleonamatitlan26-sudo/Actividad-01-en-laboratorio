<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Indexed Array</h1>
    <?php
    $Nums = [20, 40, 60, 80, 100];
    echo $Nums[0];
    ?>
    <h1>Associative Array</h1>
    <?php
    $Trabajo = [
        "Nombre" => "Ana",
        "Edad" => 25,
        "Trabajo" => "Ingeniero"
    ];
    echo $Trabajo["Nombre"];
    ?>
<br>
    <?php
    $Verduras = ["Manzana","Naranja","Banana"];
    foreach ($Verduras as $lapicero){
        echo $lapicero;
    }
    ?>
    <br>
        <?php
    $utiles = ["Cuaderno","Lapiz","Lapiceros"];
    foreach ($utiles as $scott){
        echo $scott;
    }
    ?>
<br>
        <?php
    $elementos = ["agua","viento","fuego"];
    foreach ($elementos as $Metal){
        echo $Metal;
    }
    ?>
    <br>
        <?php
    $Compu = ["PC","Monitor","Placa Madre"];
    foreach ($Compu as $Añel){
        echo $Añel;
    }
    ?>
</body>
</html>