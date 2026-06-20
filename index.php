<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Institución Educativa</title>
</head>
<body>

    <h1>Institución Educativa</h1>

    <h2>Menú de Navegación (GET)</h2>

    <a href="procesar.php?seccion=Inicio">Inicio</a> |
    <a href="procesar.php?seccion=Unidades">Unidades</a> |
    <a href="procesar.php?seccion=Contacto">Contacto</a>

    <hr>

    <h2>Formulario de Contacto (POST)</h2>

    <form action="procesar.php" method="POST">

        <label>Nombre:</label><br>
        <input type="text" name="nombre"><br><br>

        <label>Correo Electrónico:</label><br>
        <input type="email" name="correo"><br><br>

        <input type="submit" value="Enviar">

    </form>

</body>
</html>