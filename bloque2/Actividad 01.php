<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Actividad 01.css">
</head>
<body>
    <CENTER>
    <h1>Funciones Basicas </H1>
</center>
    <ul>
<li>Funcion 1</li>

<?php
function saludar () {
print ("Hola");
}
saludar ();
?>

<li> Funcion 2 </li>

<?php
function Buenosdias (){
    print ("buenos dias");
}
buenosdias ();
?>

<li> Funcion 3 </li>

<?php
function despedirse (){
    print ("Adios");
}
despedirse();
?>
</ul>
<center>
    <h2>Funciones con Parametros</h2>
</CENTER>

<ol>
    <li> Funcion 1 </li>
        <?php
        function sumar($a,$b){
            print ($a+$b);
        }
        sumar(10,5)
        ?>
        <li> Funcion 2 </li>
        <?php
        function restar($a,$b){
            print ($a-$b);
        }
        restar(10,5)
        ?>
        <li> Funcion 3 </li>
        <?php
        function multiplicar($a,$b){
            print($a*$b);
        }
        multiplicar (10,5)
        ?>
</body>
</html>