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

$datos = [
    "nick" => "",
    "nombre" => "", 
    "nif" => "", 
    "direccion" => "", 
    "poblacion" => "", 
    "provincia" => "", 
    "cp" => "", 
    "fechaNac" => "", 
    "fechaNac2" => "", 
    "foto" => ""
];

$errores = [];

if (isset($_POST["anadir"])) {

    if (isset($_POST["nick"])) {
        $nick = mb_trim($_POST["nick"]);

        if (!validaCadena($nick, 50, "")) {
            $errores["nick"][] = "El nick es incorrecto";
        }

        $datos["nick"] = $nick;
    }

    if (isset($_POST["nombre"])) {
        $nombre = mb_trim($_POST["nombre"]);

        if (!validaCadena($nombre, 50, "")) {
            $errores["nombre"][] = "El nombre es incorrecto";
        }

        $datos["nombre"] = $nombre;
    }

    if (isset($_POST["nif"])) {
        $nif = mb_trim($_POST["nif"]);

        if (!validaCadena($nif, 10, "")) {
            $errores["nif"][] = "El nif es incorrecto";
        }

        $datos["nif"] = $nif;
    }

    if (isset($_POST["direccion"])) {
        $direccion = mb_trim($_POST["direccion"]);

        if (!validaCadena($direccion, 50, "")) {
            $errores["direccion"][] = "La direccion es incorrecta";
        }

        $datos["direccion"] = $direccion;
    }

    if (isset($_POST["poblacion"])) {
        $poblacion = mb_trim($_POST["poblacion"]);

        if (!validaCadena($poblacion, 30, "")) {
            $errores["poblacion"][] = "La poblacion es incorrecta";
        }

        $datos["poblacion"] = $poblacion;
    }

    if (isset($_POST["provincia"])) {
        $provincia = mb_trim($_POST["provincia"]);

        if (!validaCadena($provincia, 30, "")) {
            $errores["provincia"][] = "La provincia es incorrecta";
        }

        $datos["provincia"] = $provincia;
    }

    if (isset($_POST["cp"])) {
        $cp = mb_trim($_POST["cp"]);

        if (!validaCadena($cp, 5, "00000")) {
            $errores["cp"][] = "El Código Postal es incorrecto";
        }

        $datos["cp"] = $cp;
    }

    if (isset($_POST["fechaNac"])) {
        $fechaNac = mb_trim($_POST["fechaNac"]);

        if ($fechaNac !== "") {
            if (!validaFecha($fechaNac, "")) {
                $errores["fechaNac"][] = "La Fecha de Nacimiento es incorrecta";
            }

            $fechaNac2 = explode("/", $fechaNac);
            $fechaNac2 = $fechaNac2[2]."-".$fechaNac2[1]."-".$fechaNac2[0];

            $datos["fechaNac"] = $fechaNac;
            $datos["fechaNac2"] = $fechaNac2;
        }else {
            $datos["fechaNac"] = $fechaNac;
            $datos["fechaNac2"] = $fechaNac;
        }   
        
        


        
    }

    
    //recojo el fichero
    if (!isset($_FILES["foto"]) || $_FILES["foto"]["error"] === UPLOAD_ERR_NO_FILE)
        {
            $datos["foto"] = ""; //nombre foto por defecto
        }
    else {
        //compruebo que se haya subido un archivo correcto
        if ($_FILES["foto"]["error"] !== 0) {
            $errores["foto"][] = "La foto indicada no es correcta";
        } 
        else if (!preg_match("/.png$/", $_FILES['foto']['name'])) { //si el fichero no es .png
            $errores["foto"][] = "La foto indicada no es .png";
        }
        else {
            $nombreSubida=RUTABASE . "/imagenes/fotos/"; 
            $nombreSubida=$nombreSubida.$_FILES['foto']['name']; 
                
            if(!move_uploaded_file($_FILES['foto']['tmp_name'],$nombreSubida)) 
            { 
                $errores["foto"][] = "La foto no se ha podido subir";
            } 

            $datos["foto"] = $_FILES['foto']['name'];
        }

        
    }
    



    if (!$errores) {

        //si no hay errores, se inserta en la bd
        $bd = conectarBD();


        //generar la consulta para una tabla
        $sentencia = "INSERT INTO usuarios (nick, nombre, nif, direccion, poblacion, provincia, cp, fecha_nacimiento, borrado, foto) VALUES ('".
        $bd->escape_string($datos["nick"]) . "', '".
        $bd->escape_string($datos["nombre"]) . "', '".
        $bd->escape_string($datos["nif"]). "', '".
        $bd->escape_string($datos["direccion"]). "', '".
        $bd->escape_string($datos["poblacion"]). "', '".
        $bd->escape_string($datos["provincia"]). "', '".
        $bd->escape_string($datos["cp"]). "', '".
        $bd->escape_string($datos["fechaNac2"]). "', '".
        "0". "', '".
        ($datos["foto"] !== "" ? $bd->escape_string($datos["foto"]): "images.png"). "');";

        //Ejecuto una sentencia SQL 
        $consulta = mysqli_query($bd, $sentencia); 

        if (!$consulta) {
            if (!$consulta) {
                die("Error MySQL: " . $bd->error . "<br><br>SQL: " . htmlspecialchars($sentencia));
            }
            // paginaError("Error al buscar los datos");
            // exit;
        }

        
    }
}

//dibuja la plantilla de la vista
inicioCabecera("RELACIÓN 9");
cabecera();
finCabecera();
inicioCuerpo("RELACIÓN 9", $barraUbicacion);
cuerpo($acceso, $errores, $datos); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo(Acceso $acceso, array $errores, array $datos)
{
?>
    <br><br>
    <form enctype="multipart/form-data" action="" method="post">
    
        <label for="nick">Nick:</label>
        <input type="text" name="nick" value="<?= $datos["nick"] ?>">
        <?php muestraErrores($errores, "nick") ?><br>

        <br>

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" value="<?= $datos["nombre"] ?>">
        <?php muestraErrores($errores, "nombre") ?><br>

        <br>

        <label for="nif">Nif:</label>
        <input type="text" name="nif" value="<?= $datos["nif"] ?>">
        <?php muestraErrores($errores, "nif") ?><br>

        <br>

        <label for="direccion">Dirección:</label>
        <input type="text" name="direccion" value="<?= $datos["direccion"] ?>">
        <?php muestraErrores($errores, "direccion") ?><br>

        <br>

        <label for="poblacion">Población:</label>
        <input type="text" name="poblacion" value="<?= $datos["poblacion"] ?>">
        <?php muestraErrores($errores, "poblacion") ?><br>

        <br>

        <label for="provincia">Provincia:</label>
        <input type="text" name="provincia" value="<?= $datos["provincia"] ?>">
        <?php muestraErrores($errores, "provincia") ?><br>

        <br>

        <label for="cp">Código postal:</label>
        <input type="text" name="cp" value="<?= $datos["cp"] ?>">
        <?php muestraErrores($errores, "cp") ?><br>

        <br>

        <label for="fechaNac">Fecha nacimiento:</label>
        <input type="text" name="fechaNac" value="<?= $datos["fechaNac"] ?>">
        <?php muestraErrores($errores, "fechaNac") ?><br>

        <br>

        <!-- FORMULARIO DE ENVIAR EL ARCHIVO -->
        
        <input name="foto" type="file" />
        <?php muestraErrores($errores, "foto") ?><br>
        <!-- ------------------ -->
            
        
        <br>
        <input type="submit" name="anadir" value="Añadir">

        <br><br>

        <a href="./index.php">Volver a Index</a>

        <br>


    </form>

    <?php

    
    



}

/**
 * Función que pinta un span con los errores para ponerlos al lado de cada campo
 *
 * @param array $errores Matriz de errores que se le pasa
 * @param string $nombreCampo Nombre del campo en la matriz para poder encontrarlo e imprimir el error correcto
 * @return void
 */
function muestraErrores (array $errores, string $nombreCampo):void {
    if ($errores) {   //mostrar los errores 
        
        
        foreach ($errores as $clave => $valor) {
            if ($clave == $nombreCampo) {
                //echo "<span class='error'>";
                foreach ($valor as $error)
                    echo "<span class='error'>$clave => $error</span><br><br>" . PHP_EOL;
                //echo "</span>";
            }
            

            
        }
        
    }
}