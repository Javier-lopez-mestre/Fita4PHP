<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Endevina el número pàgina 2</title>
</head>
<body>
    <h1>Endevina el número pàgina 2</h1>
    <p>NOMBRE ENREGISTRAT</p>
    <?php
        session_start();

        $_SESSION["ocult"] = $_POST["ocult"];

        echo "<a href='ex41pagina3.php'>Endevinar</a>";
    ?>
</body>
</html>