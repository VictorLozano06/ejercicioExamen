<?php

require_once __DIR__ . '/mConectar.php';

class mUsuario extends mConectar
{
    public function obtenerTodos()
    {
        //Saco todos los usuarios
        $sql = "SELECT * FROM usuarios ORDER BY id DESC";
        $consulta = $this->conexion->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        //Saco un usuario por su id
        $sql = "SELECT * FROM usuarios WHERE id = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute(array($id));
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function insertar($nombre, $email)
    {
        //Guardo un usuario nuevo
        $sql = "INSERT INTO usuarios (nombre, email) VALUES (?, ?)";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute(array($nombre, $email));
    }

    public function actualizar($id, $nombre, $email)
    {
        //Actualizo un usuario
        $sql = "UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute(array($nombre, $email, $id));
    }

    public function eliminar($id)
    {
        //Borro un usuario
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute(array($id));
    }
}
