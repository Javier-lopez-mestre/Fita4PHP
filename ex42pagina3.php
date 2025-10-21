<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Exercici 4.2 pàgina 3</title></head>
<body>
<h2>REPETICIÓ</h2>

<?php
if (!empty($_SESSION['frase1']) && !empty($_POST['frase2'])) {

    $f1 = explode(" ", strtolower($_SESSION['frase1']));
    $f2 = explode(" ", strtolower($_POST['frase2']));

    $coincidencias = array_intersect($f1, $f2);

    if ($coincidencias) {
        foreach ($coincidencias as $palabra) {
            echo "La paraula <b>$palabra</b> està a les dues frases.<br>";
        }
    } else {
        echo "No hi ha cap coincidència.";
    }

} else {
    echo "Falten dades.";
}
?>

<br><br>
<a href="ex42pagina1.php">Tornar a la primera pàgina</a>

</body>
</html>
