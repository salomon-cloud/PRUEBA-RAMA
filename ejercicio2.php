<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<!-- para comparar un numero ingresado con un numero aleatorio -->

<h2><center>Ejercicio 2 </center></h2>

<form action="ejercicio2.php" method="post">
    <label for="numero_ingresado">Ingresa un numero:</label>
    <input type="number" id="numero_ingresado" name="numero_ingresado" required>
    <input type="submit" value="Comparar_numero_ingresado">
</form>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numeroIngresado = $_POST['Comparar_numero_ingresado'];
        $numeroAleatorio = rand(1, 100);
        if ($numeroIngresado == $numeroAleatorio) {
            echo "<p>Haz adivinado el numero aleatorio</p>";
        } else {
            echo "<p>Lo siento fallaste el numero era $numeroAleatorio.</p>";
        }
    }
?>

<body>
    
</body>
</html>