<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear usuario</title>
</head>
<body>
    <h1>Crear usuario</h1>

    <?php //Este formulario manda a guardar ?>
    <form action="index.php?controlador=usuario&accion=guardar" method="post">
        <p>
            Nombre:
            <input type="text" name="nombre">
        </p>

        <p>
            Email:
            <input type="text" name="email">
        </p>

        <button type="submit">Guardar</button>
    </form>

    <a href="index.php?controlador=usuario&accion=listar">Volver</a>
</body>
</html>
