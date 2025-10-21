<?php
session_start();

if (isset($_POST['frase1'])) {
    $_SESSION['frase1'] = $_POST['frase1'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercici 4.2 pàgina 2</title>
</head>
<body>
    <h1>ENREGISTRA FRASE 2</h1>

    <form action="ex42pagina3.php" method="post">
        Introdueix una altra frase: <input type="text" name="frase2">
        <input type="submit" value="Comprova coincidències">
    </form>
</body>
</html>