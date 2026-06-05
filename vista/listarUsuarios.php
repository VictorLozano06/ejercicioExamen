<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
</head>
<body>
    <h1>Usuarios</h1>

    <a href="index.php?controlador=usuario&accion=crear">Nuevo</a>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>

        <?php //Aqui recorro todos los usuarios ?>
        <?php foreach ($usuarios as $u) { ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo $u['nombre']; ?></td>
                <td><?php echo $u['email']; ?></td>
                <td>
                    <a href="index.php?controlador=usuario&accion=editar&id=<?php echo $u['id']; ?>">Editar</a>
                    <a href="index.php?controlador=usuario&accion=eliminar&id=<?php echo $u['id']; ?>">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
