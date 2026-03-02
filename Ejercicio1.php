<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- un programa para convertir de minutos a horas-->
</head>
<body>
    <form action="Ejercicio1.php" method="post">
        <label for="minutos">Minutos:</label>
        <input type="number" id="minutos" name="minutos" required>
        <input type="submit" value="Convertir">
    </form>

</body>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $minutos = $_POST['minutos'];
            $horas = intdiv($minutos, 60);
            $minutosRestantes = $minutos % 60;
            echo "<p>$minutos minutos son $horas horas y $minutosRestantes minutos.</p>";
        }


    ?>

</html>