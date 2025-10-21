<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercici 4.2 pàgina 1</title>
</head>
<body>
    <h1>ENREGISTRA FRASE</h1>

    <form action="ex42pagina2.php" method="post">
        Introdueix una frase: <input type="text" name="frase1">
        <input type="submit" value="Enviar">
    </form>
</body>
</html>