<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

if (!$acceso->hayUsuario()) { //si no hay sesión iniciada, te lleva a login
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
        "nombre" => "Usuarios",
        "url" => "/aplicacion/usuarios/index.php"
    ],
    [
        "nombre" => "Borrar usuario"
    ],
];

$datos = [
    "id" => "",
    "nick" => "",
    "nombre" => "",
    "nif" => "",
    "direccion" => "",
    "poblacion" => "",
    "provincia" => "",
    "cp" => "",
    "fechaNac" => "",
    "foto" => ""
];

//el código del usuario
if (!isset($_GET["id"])) {
    paginaError("No se ha indicado un usuario válido");
    exit;
}

$datos["id"] = (int)$_GET["id"];

$bd = conectarBD();

//compruebo que el usuario existe
$sentencia = "SELECT * FROM usuarios WHERE cod_usuario = " . $datos["id"];

$consulta = mysqli_query($bd, $sentencia);

if (!$consulta) {
    paginaError("Error al buscar los datos");
    exit;
}

if (mysqli_num_rows($consulta) === 0) {
    paginaError("El usuario indicado no existe");
    exit;
}

$fila = mysqli_fetch_assoc($consulta);

//si ya estaba borrado lógicamente, tampoco se puede volver a borrar
if ($fila["borrado"]) {
    paginaError("El usuario indicado no existe");
    exit;
}

$datos["nick"] = $fila["nick"];
$datos["nombre"] = $fila["nombre"];
$datos["nif"] = $fila["nif"];
$datos["direccion"] = $fila["direccion"];
$datos["poblacion"] = $fila["poblacion"];
$datos["provincia"] = $fila["provincia"];
$datos["cp"] = $fila["cp"];
$datos["foto"] = $fila["foto"];

//la fecha viene con guiones, la muestro con barras
if ($fila["fecha_nacimiento"]) {
    $partes = explode("-", $fila["fecha_nacimiento"]);
    $datos["fechaNac"] = $partes[2] . "/" . $partes[1] . "/" . $partes[0];
}

// Si se ha confirmado el borrado
if (isset($_POST["borrar"])) {

    $sentencia = "UPDATE usuarios SET borrado = 1 WHERE cod_usuario = " . $datos["id"];

    $consulta = mysqli_query($bd, $sentencia);

    if (!$consulta) {
        paginaError("Error al borrar el usuario");
        exit;
    }

    $aclBD->setBorrado($datos["id"], true);

    //se ha borrado, se va a index.php
    header("Location: index.php");
    exit;
}

//dibuja la plantilla de la vista
inicioCabecera("RELACIÓN 9");
cabecera();
finCabecera();
inicioCuerpo("RELACIÓN 9", $barraUbicacion);
cuerpo($datos); //llamo a la vista
finCuerpo();
// **********************************************************
//vista
function cabecera() {}
//vista
function cuerpo(array $datos)
{
?>
    <br><br>
    <h3>¿Seguro que quieres borrar este usuario?</h3>

    <p>Nick: <?= htmlspecialchars($datos["nick"]) ?></p>
    <p>Nombre: <?= htmlspecialchars($datos["nombre"]) ?></p>
    <p>Nif: <?= htmlspecialchars($datos["nif"]) ?></p>
    <p>Dirección: <?= htmlspecialchars($datos["direccion"]) ?></p>
    <p>Población: <?= htmlspecialchars($datos["poblacion"]) ?></p>
    <p>Provincia: <?= htmlspecialchars($datos["provincia"]) ?></p>
    <p>Código postal: <?= htmlspecialchars($datos["cp"]) ?></p>
    <p>Fecha nacimiento: <?= htmlspecialchars($datos["fechaNac"]) ?></p>

    <?php if ($datos["foto"] !== "") { ?>
        <p><img src="/imagenes/fotos/<?= htmlspecialchars($datos["foto"]) ?>" alt="Foto" width="100"></p>
    <?php } ?>

    <form action="" method="post">
        <input type="submit" name="borrar" value="Confirmar borrado">
    </form>

    <br>

    <a href="./index.php">Cancelar y volver a Index</a>
    <a href="./verUsuario.php?id=<?= (int)$datos["id"] ?>">Cancelar y ver usuario</a>

    <br>
<?php
}
