<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

<h1>Resultado de la Solicitud</h1>

<?php

// Método GET
if(isset($_GET['seccion']))
{
    $seccion = $_GET['seccion'];

    echo "<h2>Sección Seleccionada</h2>";
    echo "<p>Ha seleccionado la sección: <strong>$seccion</strong></p>";
}

// Método POST
if(isset($_POST['nombre']) && isset($_POST['correo']))
{
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    echo "<h2>Datos del Formulario</h2>";
    echo "<p><strong>Nombre:</strong> $nombre</p>";
    echo "<p><strong>Correo:</strong> $correo</p>";
}

?>

<br>
<a href="index.php">Volver al inicio</a>

</body>
</html>