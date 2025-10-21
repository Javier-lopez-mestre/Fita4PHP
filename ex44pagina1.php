<?php
session_start();

if (!isset($_SESSION['notes'])) {
    $_SESSION['notes'] = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texte = trim($_POST['texte']); 
    if ($texte !== '') {
        $_SESSION['notes'] .= $texte . "\n\n";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prendre notes</title>
</head>
<body>
    <h1>Prendre notes</h1>

    <form action="" method="post">
        <textarea name="texte" rows="5" cols="50" placeholder="Escriu aquí la teva nota..."></textarea><br>
        <button type="submit">Enviar</button>
    </form>

    <h2>Notes acumulades:</h2>
    <pre>
<?php
    echo htmlspecialchars($_SESSION['notes']);
?>
    </pre>
</body>
</html>
