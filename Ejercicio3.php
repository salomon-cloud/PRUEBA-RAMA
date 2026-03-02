<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<!-- un programa que compare si dos palabras son analagramas -->

<h2><center>Ejercicio 3 </center></h2>
<body>
    
<form action="Ejercicio3.php" method="post">
    <label for="palabra1">Ingresa la primera palabra :</label>
    <input type="text" id="palabra_uno" name="palabra_uno" required>
    <br><br>
    <label for="palabra2">Ingresaa las segunda palabra:</label>
    <input type="text" id="palabra_dos" name="palabra_dos" required>
    <br><br>
    <input type="submit" value="Comparar palabras">
</form>
</body>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $palabraUno = $_POST['palabra_uno'];
        $palabraDos = $_POST['palabra_dos'];

        $arrayPalabraUno = str_split(strtolower(preg_replace("/\s+/", "", $palabraUno)));
        $arrayPalabraDos = str_split(strtolower(preg_replace("/\s+/", "", $palabraDos)));

        sort($arrayPalabraUno);
        sort($arrayPalabraDos);

        if ($arrayPalabraUno == $arrayPalabraDos) {
            echo "<p>Las palabras '$palabraUno' y '$palabraDos' son anagramas.</p>";
        } else {
            echo "<p>Las palabras '$palabraUno' y '$palabraDos' no son anagramas.</p>";
        }
    }

