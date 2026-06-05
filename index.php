<?php

//Cojo el controlador, si no viene uso usuario
$nombreControlador = isset($_GET['controlador']) ? $_GET['controlador'] : 'usuario';
//Cojo la accion, si no viene uso listar
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';

//Monto el nombre de la clase del controlador
$claseControlador = 'c' . ucfirst($nombreControlador);
//Monto la ruta del archivo
$archivoControlador = 'controlador/' . $claseControlador . '.php';

//Si existe el archivo, lo cargo
if (file_exists($archivoControlador)) {
    require_once $archivoControlador;

    //Creo el controlador
    $controlador = new $claseControlador();

    //Si existe el metodo, lo lanzo
    if (method_exists($controlador, $accion)) {
        $datos = $controlador->$accion();

        //Si devuelve datos, los convierto en variables
        if (is_array($datos)) {
            extract($datos);
        }

        //Si hay vista, la cargo
        if (!empty($controlador->vista)) {
            require 'vista/' . $controlador->vista;
        }
    } else {
        echo 'La accion no existe';
    }
} else {
    echo 'El controlador no existe';
}
