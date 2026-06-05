<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar usuario</title>
</head>
<body>
    <h1>Editar usuario</h1>

    <?php //Este formulario manda a actualizar ?>
    <form action="index.php?controlador=usuario&accion=actualizar" method="post">
        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

        <p>
            Nombre:
            <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>">
        </p>

        <p>
            Email:
            <input type="text" name="email" value="<?php echo $usuario['email']; ?>">
        </p>

        <button type="submit">Actualizar</button>
    </form>

    <a href="index.php?controlador=usuario&accion=listar">Volver</a>
</body>
</html>
