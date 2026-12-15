<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$usuario = getenv("MYSQL_USER"); //cogemos del .env la variable de entorno MYSQL_USER
$contrasenia = getenv("MYSQL_PASSWORD");
$servidor = getenv("MYSQL_SERVIDOR");
$basedatos = getenv("MYSQL_DATABASE");

function conectarBD() : mysqli {

    mysqli_report(MYSQLI_REPORT_OFF);

    $usuario = getenv("MYSQL_USER"); //cogemos del .env la variable de entorno MYSQL_USER
    $contrasenia = getenv("MYSQL_PASSWORD");
    $servidor = getenv("MYSQL_SERVIDOR");
    $basedatos = getenv("MYSQL_DATABASE");

    //Sintaxis procedimental 
    //Establece una conexión a un servidor MySQL 
    //el arroba @ es para que no generara la salida estándar de los warnings (si hay algo mal, no salen warnings)
    $bd = @mysqli_connect($servidor, $usuario, $contrasenia, $basedatos); 

    if (!$bd || $bd->connect_errno) { //  si ha fallado o hay algún error

        paginaError("No se ha podido conectar a la base de datos");
        exit;
    }

    //establece la página de códigos del cliente 
    $bd->set_charset("utf8"); 


    return $bd;
}