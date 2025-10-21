<?php
    session_start(); 

    if (!isset($_SESSION['text'])) {
        $_SESSION['text'] = '';
    }

    if (isset($_GET['lletra'])) {
        $_SESSION['text'] .= $_GET['lletra'];
    }

    if (isset($_GET['accio']) && $_GET['accio'] == 'esborrar') {
        $_SESSION['text'] = '';
    }

    if (isset($_GET['espacio']) && $_GET['espacio'] == 'espai') {
        $_SESSION['text'] .= ' ';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TECLAT DE PANTALLA</title>
    <style>
        body {
            text-align: center;
            font-family: Arial, sans-serif;
            margin-top: 50px;
        }

        input {
            width: 60%;
            padding: 10px;
            font-size: 18px;
            text-align: center;
        }

        a {
            display: inline-block;
            margin: 8px;
            font-size: 24px;
            text-decoration: none;
            color: black;
            background-color: #e0e0e0;
            padding: 10px 15px;
            border-radius: 8px;
            transition: 0.2s;
        }

        a:hover {
            background-color: #c0c0c0;
        }

        h2 {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<h2>TECLAT DE PANTALLA</h2>

<input type="text" value="<?php echo $_SESSION['text']; ?>" readonly><br><br>

<a href="?lletra=A">A</a>
<a href="?lletra=B">B</a>
<a href="?lletra=C">C</a>
<a href="?lletra=D">D</a>
<a href="?lletra=E">E</a>
<a href="?lletra=F">F</a>
<a href="?lletra=G">G</a>
<a href="?lletra=H">H</a>
<a href="?lletra=I">I</a>
<a href="?lletra=J">J</a>
<a href="?lletra=K">K</a>
<a href="?lletra=L">L</a>
<a href="?lletra=M">M</a>
<a href="?lletra=N">N</a>
<a href="?lletra=Ñ">Ñ</a>
<a href="?lletra=O">O</a>
<a href="?lletra=P">P</a>
<a href="?lletra=Q">Q</a>
<a href="?lletra=R">R</a>
<a href="?lletra=S">S</a>
<a href="?lletra=T">T</a>
<a href="?lletra=U">U</a>
<a href="?lletra=V">V</a>
<a href="?lletra=W">W</a>
<a href="?lletra=X">X</a>
<a href="?lletra=Y">Y</a>
<a href="?lletra=Z">Z</a>
<a href="?espacio=espai">ESPAI</a><br><br>

<a href="?accio=esborrar">Esborrar text</a>

</body>
</html>
