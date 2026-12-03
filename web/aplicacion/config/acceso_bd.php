<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

$barraUbicacion = [
    [
        "nombre" => "Inicio",
        "url" => "/index.php"
    ],
    [
        "nombre" => "acceso base de datos"
    ],
    
];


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


//generar la consulta para una tabla
$sentSelect = "*";
$sentFrom = " personas";
$sentWhere = "";
$sentOrder = "nombre";

//miro si hay filtrado (siempre tocamos la parte del where en los filtrados)
if (isset($_POST["filtro"])) {

    $nombre = mb_trim($_POST["nombre"])??"";

    if ($nombre) { //si hay nombre
        $nombre = mb_strtoupper($nombre);
        $sentWhere = "upper(nombre) regexp '.*$nombre.*'";
    }
}



//relleno la sentencia
$sentencia = "SELECT $sentSelect " . 
                "   from $sentFrom ";
if ($sentWhere) 
    $sentencia .= "     where $sentWhere";

if ($sentOrder) {
    $sentencia .= "     order by $sentOrder";
}



//Ejecuto una sentencia SQL 
$consulta = mysqli_query($bd, $sentencia); 

$filas = [];

while ($fila = mysqli_fetch_assoc($consulta)) {

    $fila["enlace"] = "<a href=\"prueba_bd_abrir.php?id={$fila["id_persona"]}\">" .
                        "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\">" .
                        "</a>".
                        "<a href=\"prueba_bd_modificar.php?id={$fila["id_persona"]}\">" .
                        "<img src=\"/imagenes/24x24/modificar.png\" alt=\"modificar\">" .
                        "</a>";

    $filas[] = $fila;
}

//$fila = mysqli_fetch_assoc($consulta);


// Cerramos la conexión (buena práctica)
mysqli_close($bd);


//dibuja la plantilla de la vista
inicioCabecera("PROYECTO");
cabecera();
finCabecera();
inicioCuerpo("PROYECTO", $barraUbicacion);
cuerpo(); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo()
{
?>
    <br><br>
    
    <?php

    




}

