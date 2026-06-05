<?php

class mConectar
{
    public $conexion;

    public function __construct()
    {
        //Aqui guardo la conexion para usarla en todos los modelos
        $this->conexion = $this->conectar();
    }

    public function conectar()
    {
        //Cojo las lineas del env
        $lineas = file(__DIR__ . '/../config/.env');
        $datos = array();

        //Aqui separo clave y valor
        foreach ($lineas as $linea) {
            $linea = trim($linea); //El trim es para quitar los espacios en blanco y saltos de linea

            if ($linea != '') {
                $partes = explode('=', $linea, 2); //El explode es para separar la clave y el valor, el 2 es para que solo separe en 2 partes, por si el valor tiene un = por ejemplo DB_PASS=mi=contraseña
                $datos[$partes[0]] = isset($partes[1]) ? $partes[1] : '';
            }
        }

        //Saco los datos de conexion
        $host = $datos['DB_HOST'];
        $bd = $datos['DB_NAME'];
        $user = $datos['DB_USER'];
        $pass = $datos['DB_PASS'];

        //Aqui hago la conexion
        $conexion = new PDO("mysql:host=$host;dbname=$bd;charset=utf8", $user, $pass);
        //Esto es para que saque errores
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $conexion;
    }
}
