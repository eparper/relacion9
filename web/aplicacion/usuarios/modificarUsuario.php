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
    "foto" => "",
    "id" => "",
    "contrasenia" => "",
    "contraseniaConfirmar" => "",
    "roleSeleccionado" => ""
];

$errores = [];
$fila = "";

if (isset($_GET["id"])) {

    $datos["id"] = (int) $_GET["id"];

    $bd = conectarBD();

    //generar la consulta para una tabla
    $sentSelect = "*";
    $sentFrom = " usuarios";
    $sentWhere = "cod_usuario = ". $datos["id"];
    $sentOrder = "";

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

    if (!$consulta) {
        paginaError("Error al buscar los datos");
        exit;
    }

    // Si no existe el usuario -> Error
    if (mysqli_num_rows($consulta) === 0) {
        paginaError("El usuario indicado no existe");
        exit;
    }

    $fila = mysqli_fetch_assoc($consulta);

    $datos["nick"] = $fila["nick"];
    $datos["nombre"] = $fila["nombre"];
    $datos["nif"] = $fila["nif"];
    $datos["direccion"] = $fila["direccion"];
    $datos["poblacion"] = $fila["poblacion"];
    $datos["provincia"] = $fila["provincia"];
    $datos["cp"] = $fila["cp"];
    $datos["fechaNac"] = $fila["fecha_nacimiento"];

    $fechaNac2 = explode("-", $datos["fechaNac"]);
    $fechaNac2 = $fechaNac2[2]."/".$fechaNac2[1]."/".$fechaNac2[0];

    $datos["fechaNac2"] = $fechaNac2;
    $datos["foto"] = $fila["foto"];

    
    
}

if (isset($_POST["contrasenia"])) {
    $contrasenia = mb_trim($_POST["contrasenia"]);

    $datos["contrasenia"] = $contrasenia;
}

if (isset($_POST["contraseniaConfirmar"])) {
    $contraseniaConfirmar = mb_trim($_POST["contraseniaConfirmar"]);

    if ($datos["contrasenia"] !== $contraseniaConfirmar) {
        $errores["contraseniaConfirmar"][] = "Las contraseñas deben coincidir";
    }

    $datos["contraseniaConfirmar"] = $contraseniaConfirmar;
}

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

    if (isset($_POST["selectRole"])) {
        $roleSeleccionado = $_POST["selectRole"];

        $datos["roleSeleccionado"] = $roleSeleccionado;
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
        else if (!preg_match("/.(png|jpg)$/", $_FILES['foto']['name'])) { //si el fichero no es .png
            $errores["foto"][] = "La foto indicada no es .png";
        }
        else {

            $cadenaRandom = "";

            //nombre random
            $letras = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";

            for ($cont = 0; $cont < 20; $cont++) {

                $random = mt_rand(0, mb_strlen($letras) - 1);
                $cadenaRandom .= $letras[$random];
            }


            $nombreSubida=RUTABASE . "/imagenes/fotos/"; 
            $extension = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
            $nombreSubida=$nombreSubida.$cadenaRandom. ".".$extension; 
            $nombreFoto = $cadenaRandom. ".".$extension;
                
            if(!move_uploaded_file($_FILES['foto']['tmp_name'],$nombreSubida)) 
            { 
                $errores["foto"][] = "La foto no se ha podido subir";
            } 


            

            $datos["foto"] = $nombreFoto;
        }

        
    }

    
    



    if (!$errores) {

        if (isset($_GET["id"])) {

            $datos["id"] = $_GET["id"];

            $bd = conectarBD();

            $id = (int)$datos["id"];

            //relleno la sentencia
            $sentencia = "UPDATE usuarios
                SET nombre = '" . $bd->escape_string($datos["nombre"]) . "',
                    nif = '" . $bd->escape_string($datos["nif"]) . "',
                    direccion = '" . $bd->escape_string($datos["direccion"]) . "',
                    poblacion = '" . $bd->escape_string($datos["poblacion"]) . "',
                    provincia = '" . $bd->escape_string($datos["provincia"]) . "',
                    cp = '" . $bd->escape_string($datos["cp"]) . "',
                    fecha_nacimiento = '" . $bd->escape_string($datos["fechaNac2"]) . "',
                    foto = '" . $bd->escape_string($datos["foto"]) . "'
                        WHERE cod_usuario = " . $id;
        
            //Ejecuto una sentencia SQL 
            $consulta = mysqli_query($bd, $sentencia); 

            $aclBD->setUsuarioRole($datos["id"], $datos["roleSeleccionado"]);

            if (!$consulta) {
                paginaError("Error al buscar los datos");
                exit;
            }

        
            
        }
        //se ha actualizado la bd

        $aclBD->setContrasenia($datos["id"], $datos["contrasenia"]); 

        //se va a verUsuario.php
        header("Location: verUsuario.php?id=" . (int) $datos["id"]);
        exit;

        
    }
}

//dibuja la plantilla de la vista
inicioCabecera("RELACIÓN 9");
cabecera();
finCabecera();
inicioCuerpo("RELACIÓN 9", $barraUbicacion);
cuerpo($acceso, $errores, $datos, $aclBD); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo(Acceso $acceso, array $errores, array $datos, ACLBD $aclBD)
{
?>
    <br><br>
    <form enctype="multipart/form-data" action="" method="post">
    
        <label for="nick">Nick:</label>
        <input type="text" name="nick" value="<?= $datos["nick"] ?>" readonly>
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
        <input type="text" name="fechaNac" value="<?= $datos["fechaNac2"] ?>">
        <?php muestraErrores($errores, "fechaNac") ?><br>

        <br>

        

        <!-- FORMULARIO DE ENVIAR EL ARCHIVO -->
        <img width="100" src="/imagenes/fotos/<?php echo ($datos["foto"] !== "" ? $datos["foto"]: "images.png") ?>"><br>
        <input name="foto" type="file" />
        <?php muestraErrores($errores, "foto") ?><br>
        <!-- ------------------ -->
            
        <br>
        <select name="selectRole">
            <?php 
            foreach ($aclBD->dameRoles() as $codRole => $role) {
                ?>
                    <option value="<?= $codRole ?>" <?php echo ($datos["roleSeleccionado"] == $codRole? "selected": "") ?>><?= $role ?></option>
                <?php
            }
            ?>
        </select>
        
        <br>
        <input type="submit" name="anadir" value="Modificar">

        <br><br>

        <a href="./index.php">Volver a Index</a>
        <a href="./verUsuario.php?id=<?= (int)$datos["id"] ?>">Ver usuario</a>

        <br>


    </form>
    <br><br>

    <form method="post">

        <label for="contrasenia">Contraseña:</label>
        <input type="password" name="contrasenia" value="<?= $datos["contrasenia"] ?>">
        <?php muestraErrores($errores, "contrasenia") ?><br>

        <br>

        <label for="contraseniaConfirmar">Contraseña:</label>
        <input type="password" name="contraseniaConfirmar" value="<?= $datos["contraseniaConfirmar"] ?>">
        <?php muestraErrores($errores, "contraseniaConfirmar") ?><br>

        <br>
        <input type="submit" name="anadirContra" value="Modificar contraseña">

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