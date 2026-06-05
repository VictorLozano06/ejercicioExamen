<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar usuario</title>
</head>
<body>
    <h1>Eliminar usuario</h1>

    <p>Vas a borrar este usuario:</p>
    <p>ID: <?php echo $usuario['id']; ?></p>
    <p>Nombre: <?php echo $usuario['nombre']; ?></p>
    <p>Email: <?php echo $usuario['email']; ?></p>

    <?php //Este formulario confirma el borrado ?>
    <form action="index.php?controlador=usuario&accion=borrar" method="post">
        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
        <button type="submit">Confirmar borrado</button>
    </form>

    <a href="index.php?controlador=usuario&accion=listar">Cancelar</a>
</body>
</html>
