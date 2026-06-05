<?php

require_once __DIR__ . '/../modelo/mUsuario.php';

class cUsuario
{
    public $vista;
    public $modelo;

    public function __construct()
    {
        //Aqui creo el modelo
        $this->modelo = new mUsuario();
    }

    public function listar()
    {
        //Pido todos los usuarios
        $usuarios = $this->modelo->obtenerTodos();
        //Guardo la vista que toca
        $this->vista = 'listarUsuarios.php';
        return array('usuarios' => $usuarios);
    }

    public function crear()
    {
        //Guardo la vista que toca
        $this->vista = 'crearUsuario.php';
        return array();
    }

    public function guardar()
    {
        //Si vienen datos, guardo
        if (isset($_POST['nombre']) && isset($_POST['email'])) {
            $this->modelo->insertar($_POST['nombre'], $_POST['email']);
        }

        //Vuelvo al listado
        header('Location: index.php?controlador=usuario&accion=listar');
    }

    public function editar()
    {
        //Busco el usuario por id
        if (isset($_GET['id'])) {
            $usuario = $this->modelo->obtenerPorId($_GET['id']);
            //Guardo la vista que toca
            $this->vista = 'editarUsuario.php';
            return array('usuario' => $usuario);
        }

        return array();
    }

    public function actualizar()
    {
        //Si vienen datos, actualizo
        if (isset($_POST['id']) && isset($_POST['nombre']) && isset($_POST['email'])) {
            $this->modelo->actualizar($_POST['id'], $_POST['nombre'], $_POST['email']);
        }

        //Vuelvo al listado
        header('Location: index.php?controlador=usuario&accion=listar');
    }

    public function eliminar()
    {
        //Busco el usuario que voy a borrar
        if (isset($_GET['id'])) {
            $usuario = $this->modelo->obtenerPorId($_GET['id']);
            //Guardo la vista que toca
            $this->vista = 'eliminarUsuario.php';
            return array('usuario' => $usuario);
        }

        return array();
    }

    public function borrar()
    {
        //Si viene el id, borro
        if (isset($_POST['id'])) {
            $this->modelo->eliminar($_POST['id']);
        }

        //Vuelvo al listado
        header('Location: index.php?controlador=usuario&accion=listar');
    }
}
