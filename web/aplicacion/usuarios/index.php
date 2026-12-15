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

$bd = conectarBD();


//generar la consulta para una tabla
$sentSelect = "*";
$sentFrom = " usuarios";
$sentWhere = "";
$sentOrder = "";


if (isset($_POST["filtrar"])) {

    $nick = mb_trim($_POST["nick"]);
    $provincia = mb_trim($_POST["provincia"]);
    $borrado = $_POST["borrado"];
    $ordenacion = $_POST["ordenacion"];

    $arrayWhere = [];

    if ($nick !== "") {
        $arrayWhere[] = "nick like '%{$bd->escape_string($nick)}%'";        
    }

    if ($provincia !== "") {
        $arrayWhere[] = "provincia like '%{$bd->escape_string($provincia)}%'";        
    }

    if ($borrado == "1" || $borrado == "0") {
        $arrayWhere[] = "borrado = $borrado";        
    }

    $sentWhere = implode(" and ", $arrayWhere);

    //ORDENACIÓN
    $sentOrder = $ordenacion;
    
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

if (!$consulta) {
    paginaError("Error al buscar los datos");
    exit;
}

$filas = [];

while ($fila = mysqli_fetch_assoc($consulta)) {

    $fila["enlace"] = "<a href=\"verUsuario.php?id={$fila["cod_usuario"]}\">" .
                        "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\">" .
                        "</a>"; 

                        if ($acceso->puedePermiso(3)) {
                            $fila["enlace"] .= "<a href=\"modificarUsuario.php?id={$fila["cod_usuario"]}\">" .
                                            "<img src=\"/imagenes/24x24/modificar.png\" alt=\"modificar\">" .
                                            "</a>" . 
                                            "<a href=\"borrarUsuario.php?id={$fila["cod_usuario"]}\">" .
                                            "<img src=\"/imagenes/24x24/borrar.png\" alt=\"borrar\">" .
                                            "</a>";
                        }
                        

    $filas[] = $fila;
}

$arrayOrden = [

    "nick" => "Nick",
    "nombre" => "Nombre",
    "nif" => "Nif",
    "direccion" => "Dirección",
    "poblacion" => "Población",
    "provincia" => "Provincia",
    "cp" => "Código postal",
    "fecha_nacimiento" => "Fecha nacimiento",
    "borrado" => "Borrado",
    "foto" => "Foto"
];

if (isset($_POST["anadirUsuario"])) {
    header("Location: nuevoUsuario.php");
    exit;
}

//dibuja la plantilla de la vista
inicioCabecera("RELACIÓN 9");
cabecera();
finCabecera();
inicioCuerpo("RELACIÓN 9", $barraUbicacion);
cuerpo($filas, $arrayOrden, $acceso); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo(array $filas, array $arrayOrden, Acceso $acceso)
{
?>
    <br><br>
    <form method="post">
    <?php

    
    if ($acceso->puedePermiso(3)) {
    ?>
    <input type="submit" name="anadirUsuario" value="Añadir usuario">

    <?php } ?>
    <br><br>
    <label for="nick">Nick:</label>
    <input type="text" name="nick">


    <label for="provincia">Provincia:</label>
    <input type="text" name="provincia">


    <select name="borrado">
        <option value="">Todos</option>
        <option value="0">No</option>
        <option value="1">Sí</option>
    </select>


    <select name="ordenacion">

        <option value="">No ordenar</option>
        <?php 

            foreach ($arrayOrden as $indice => $campo) {
                ?>
                <option value="<?php echo $indice ?>"><?= $campo ?></option>
                <?php
            }
        ?>
    </select>

    <input type="submit" value="Filtrar" name="filtrar">
    </form>
    <br><br>

    <table border="1">
        <tr>
            <th>Nick</th>
            <th>Nombre</th>
            <th>Nif</th>
            <th>Dirección</th>
            <th>Población</th>
            <th>Provincia</th>
            <th>Código Postal</th>
            <th>Fecha nacimiento</th>
            <th>Borrado</th>
            <th>Foto</th>
            <th>Operaciones</th>
        </tr>

        
            <?php 
            
            foreach ($filas as $user) {
                ?>
                <tr>

                    <td><?php echo $user["nick"] ?></td>
                    <td><?php echo $user["nombre"] ?></td>
                    <td><?php echo $user["nif"] ?></td>
                    <td><?php echo $user["direccion"] ?></td>
                    <td><?php echo $user["poblacion"] ?></td>
                    <td><?php echo $user["provincia"] ?></td>
                    <td><?php echo $user["cp"] ?></td>
                    <td><?php echo $user["fecha_nacimiento"] ?></td>
                    <td><?php echo $user["borrado"] ?></td>
                    <td><img width="100" src="/imagenes/fotos/<?php echo ($user["foto"] !== "" ? $user["foto"]: "images.png") ?>"></td>
                    <td><?php echo $user["enlace"] ?></td>
                </tr>
                <?php
            }
            
            ?>
        
    </table>

    <?php

    
    



}

