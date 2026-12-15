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

if (!$acceso->puedePermiso(2)) {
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
    "id" => ""
];

$errores = [];

$fila = [];

if (isset($_GET["id"])) {

    $datos["id"] = $_GET["id"];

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

    

    $fila = mysqli_fetch_assoc($consulta);


    // Si no existe el usuario -> Error
    if (mysqli_num_rows($consulta) === 0) {
        paginaError("El usuario indicado no existe");
        exit;
    }
    
}

//dibuja la plantilla de la vista
inicioCabecera("RELACIÓN 9");
cabecera();
finCabecera();
inicioCuerpo("RELACIÓN 9", $barraUbicacion);
cuerpo($acceso, $datos, $fila); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo(Acceso $acceso, array $datos, array $fila)
{
?>
    <br><br>
    <form action="" method="post">
    
        <label for="nick">Nick:</label>
        <input type="text" name="nick" value="<?= $fila["nick"] ?>" readonly>
        

        <br>

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" value="<?= $fila["nombre"] ?>" readonly>
        

        <br>

        <label for="nif">Nif:</label>
        <input type="text" name="nif" value="<?= $fila["nif"] ?>" readonly>
        
        <br>

        <label for="direccion">Dirección:</label>
        <input type="text" name="direccion" value="<?= $fila["direccion"] ?>" readonly>
        

        <br>

        <label for="poblacion">Población:</label>
        <input type="text" name="poblacion" value="<?= $fila["poblacion"] ?>" readonly>
        

        <br>

        <label for="provincia">Provincia:</label>
        <input type="text" name="provincia" value="<?= $fila["provincia"] ?>" readonly>
        

        <br>

        <label for="cp">Código postal:</label>
        <input type="text" name="cp" value="<?= $fila["cp"] ?>" readonly>
        

        <br>

        <label for="fechaNac">Fecha nacimiento:</label>
        <input type="text" name="fechaNac" value="<?= $fila["fecha_nacimiento"] ?>" readonly>
        

        <br>

        <!-- FORMULARIO DE ENVIAR EL ARCHIVO -->
        
        <img width="100" src="/imagenes/fotos/<?php echo ($fila["foto"] !== "" ? $fila["foto"]: "images.png") ?>">
       
        <!-- ------------------ -->
            
        
        <br>
        <input type="submit" name="anadir" value="Añadir">

        <br><br>

        <?php 
            if ($acceso->puedePermiso(3)) {
                ?>

                    <a href="./modificarUsuario.php?id=<?= (int)$datos["id"] ?>">Modificar usuario</a>
                    <a href="./borrarUsuario.php?id=<?= (int)$datos["id"] ?>">Borrar</a>
                <?php
            }
        
        ?>

        <a href="./index.php">Volver a Index</a>


        <br>


    </form>

    <?php

    
    



}
