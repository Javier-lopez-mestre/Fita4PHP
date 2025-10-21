<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Endevina el número pàgina 3</title>
</head>
<body>
    <h1>Endevina el número pàgina 3</h1>

    <p>ENDEVINA EL NOMBRE</p>
    <form action=""></form>

    <?php
        session_start();

        if (!isset($_POST['endevinar'])) {
            echo "<form method='post'>";
            echo "<input type'number' name='endevinar'/>";
            echo "<input type='submit'/>";
            echo "</form>";
        } else {
            $ocult = $_SESSION['ocult'];
            $endevinar = $_POST['endevinar'];
            if ($ocult == $endevinar) {
                echo "<a href='ex41pagina1.php'>Felicitats: el número és $ocult!</a>";
            } else {
                if ($endevinar > $ocult) {
                    echo "<p>El nombre $endevinar és major que el nombre a endevinar</p>";
                } else {
                    echo "<p>El nombre $endevinar és menor que el nombre a endevinar</p>";
                }
            }
            echo "<form method='post'>";
            echo "<input type'number' name='endevinar'/>";
            echo "<input type='submit'/>";
            echo "</form>";
        }
    ?>
</body>
</html>