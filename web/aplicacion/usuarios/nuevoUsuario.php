<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

if (!$acceso->hayUsuario()) { //si no hay sesión iniciada, te lleva a login
    //se guarda siempre la ruta en la que estamos para que al cerrar sesión, 
    //se guarde la página en la que estábamos
    $_SESSION["paginaActual"] = $_SERVER["REQUEST_URI"];
    header("Location: /aplicacion/acceso/login.php");
    exit; 
}

if (!$acceso->puedePermiso(2) && !$acceso->puedePermiso(3)) {
    paginaError("Error de permisos");
    exit; //importante el exit!!!
}

$barraUbicacion = [
    [
        "nombre" => "Inicio",
        "url" => "/index.php"
    ],
    [
        "nombre" => "Usuarios"
    ],
    
];



//dibuja la plantilla de la vista
inicioCabecera("RELACIÓN 9");
cabecera();
finCabecera();
inicioCuerpo("RELACIÓN 9", $barraUbicacion);
cuerpo($acceso); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo(Acceso $acceso)
{
?>
    <br><br>
    <form method="post">
    
        <label for="nick">Nick:</label>
        <input type="text" name="nick">

        <br>

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre">

        <br>

        <label for="nif">Nif:</label>
        <input type="text" name="nif">

        <br>

        <label for="direccion">Dirección:</label>
        <input type="text" name="direccion">

        <br>

        <label for="poblacion">Población:</label>
        <input type="text" name="poblacion">

        <br>

        <label for="provincia">Provincia:</label>
        <input type="text" name="provincia">

        <br>

        <label for="cp">Código postal:</label>
        <input type="text" name="cp">

        <br>

        <label for="fechaNac">Fecha nacimiento:</label>
        <input type="text" name="fechaNac">

        <br>

        <label for="foto">Foto:</label>
        <input type="file" name="foto">

        <br>


    </form>

    <?php

    
    



}

