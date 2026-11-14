<?php
session_start();

if(!isset($_SESSION['idUsuario']))
{
    header("Location: login.html");
    exit();
}
require_once("conexion.php");

$misFavoritos = array();

$stmtMisFavoritos = sqlsrv_query(
    $conn,
    "SELECT idJuego
     FROM Favorito
     WHERE idUsuario = ?",
    array($_SESSION['idUsuario'])
);

if($stmtMisFavoritos)
{
    while($filaFavorito = sqlsrv_fetch_array(
        $stmtMisFavoritos,
        SQLSRV_FETCH_ASSOC
    ))
    {
        $misFavoritos[] = (int) $filaFavorito['idJuego'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GameHub</title>

<link rel="stylesheet" href="estilos.css">
<link rel="stylesheet" href="principal.css">

</head>

<body>

<div id="seccion-catalogo">

<?php if(isset($_GET['juego'])) { ?>

<div class="mensaje-exito">
    ✅ Juego registrado correctamente.
</div>

<?php } ?>

<?php if(isset($_GET['favorito']) && $_GET['favorito'] == "guardado") { ?>

<div class="mensaje-exito">
    ⭐ Juego guardado en tu perfil.
</div>

<?php } ?>

<?php if(isset($_GET['favorito']) && $_GET['favorito'] == "quitado") { ?>

<div class="mensaje-exito">
    🗑️ Juego eliminado de tu perfil.
</div>

<?php } ?>

<?php if(isset($_GET['favorito']) && $_GET['favorito'] == "error") { ?>

<div class="mensaje-error">
    No fue posible actualizar tus favoritos.
</div>

<?php } ?>

<header>

    <div class="logo-header">

        <img
        src="Imagenes/logo1.png"
        alt="Logo GameHub"
        class="logo-personalizado">

        <h2>GAMEHUB</h2>

    </div>
   

    <div class="usuario-panel">

    <span>
        Bienvenido,
        <b style="color:#8b7cf6;">
            <?php echo $_SESSION['usuario']; ?>
        </b>
    </span>

    <a href="perfil.php" class="admin-btn">
        Mi perfil
    </a>

    <a href="logout.php" class="admin-btn">
        Cerrar sesión
    </a>

</div>

<?php if($_SESSION['esAdmin']) { ?>

<div class="admin-menu">


    <!--<a href="tipos.php" class="admin-btn">
        Tipos
    </a>

    <a href="clasificaciones.php" class="admin-btn">
        Clasificaciones
    </a>

    <a href="desarrolladores.php" class="admin-btn">
        Desarrolladores
    </a>

    <a href="distribuidoras.php" class="admin-btn">
        Distribuidoras
    </a>-->

    <a href="juegos.php" class="admin-btn">
        Añadir Juego
    </a>

</div>

<?php } ?>

    </div>

</header>

<div class="filtros">

        <div class="contenedor-busqueda">

            <label>Buscar:</label>

            <input
            type="text"
            id="txtBuscar"
            placeholder="Buscar...">

        </div>
    
    <div>
        
        <label>Plataforma:</label>

        <select id="sel-cat">
            <option value="todos">Todas</option>
            <option value="PC">PC</option>
            <option value="PS1">PS1</option>
            <option value="PS2">PS2</option>
            <option value="PS3">PS3</option>
            <option value="PS4">PS4</option>
            <option value="PS5">PS5</option>
            <option value="NDS">NDS</option>
            <option value="GAMEBOY">GAMEBOY</option>
        </select>
    </div>

    <div>
        <label>Categoría:</label>

        <select id="sel-sub">

                <option value="todos">
                    Todos
                </option>

                <?php

                $sqlCategorias =
                "SELECT * FROM Categoria ORDER BY nombre";

                $stmtCategorias =
                sqlsrv_query($conn, $sqlCategorias);

                while($categoria =
                    sqlsrv_fetch_array(
                        $stmtCategorias,
                        SQLSRV_FETCH_ASSOC))
                {
                    ?>

                    <option
                    value="<?php echo strtolower($categoria['nombre']); ?>">

                        <?php echo $categoria['nombre']; ?>

                    </option>

                     <?php
                }

                 ?>

        </select>
    </div>

</div>

<div class="grid">

<?php


$sql = "
SELECT

J.idJuego,
J.nombre,
J.descripcion,
J.sinopsis,
J.modoJuego,
J.numJugador,
J.tamanoGB,
J.version,
J.rutaImagen,
J.urlOficial,

C.nombre AS categoria,
SC.nombre AS subcategoria,
T.nombre AS tipo,
CL.codigo AS clasificacion,

D.nombre AS desarrollador,
DI.nombre AS distribuidora,

STRING_AGG(P.nombre, ' ') AS plataformas

FROM Juego J

INNER JOIN Categoria C
ON J.idCategoria = C.idCategoria

INNER JOIN Subcategoria SC
ON J.idSubcategoria = SC.idSubcategoria

LEFT JOIN Tipo T
ON J.idTipo = T.idTipo

INNER JOIN Clasificacion CL
ON J.idClasificacion = CL.idClasificacion

INNER JOIN Desarrollador D
ON J.idDesarrollador = D.idDesarrollador

INNER JOIN Distribuidora DI
ON J.idDistribuidora = DI.idDistribuidora

LEFT JOIN Disponibilidad DP
ON J.idJuego = DP.idJuego

LEFT JOIN Plataforma P
ON DP.idPlataforma = P.idPlataforma

GROUP BY

J.idJuego,
J.nombre,
J.descripcion,
J.sinopsis,
J.modoJuego,
J.numJugador,
J.tamanoGB,
J.version,
J.rutaImagen,
J.urlOficial,

C.nombre,
SC.nombre,
T.nombre,
CL.codigo,

D.nombre,
DI.nombre

ORDER BY J.nombre ASC
";

$stmt = sqlsrv_query($conn, $sql);

while($juego = sqlsrv_fetch_array(
        $stmt,
        SQLSRV_FETCH_ASSOC))
{
?>

    <div class="card elemento-juego"

        data-categoria="<?php echo strtolower($juego['categoria']); ?>"

        data-plataforma="<?php echo strtolower($juego['plataformas']); ?>">

        <img
            src="<?php echo $juego['rutaImagen']; ?>"
            alt="<?php echo $juego['nombre']; ?>">

            <h3>
                <?php echo $juego['nombre']; ?>
            </h3>

    

            <p>
                <?php echo $juego['descripcion']; ?>
            </p>
<!-- Cuadro plataforma -->

<div class="plataformas-card">

<?php

$listaPlataformas =
explode(" ", $juego['plataformas']);

foreach($listaPlataformas as $plataforma)
{
?>

    <span class="tag-plataforma">
        <?php echo $plataforma; ?>
    </span>

<?php
}

?>

</div>



            
<!-- cuadro de categoria y sub categoria -->
    <div>

    <span class="tag">
        <?php echo $juego['categoria']; ?>
    </span>

    <span class="tag">
        <?php echo $juego['subcategoria']; ?>
    </span>

    </div>
<!-- Boton favoritos -->

<form
action="favorito.php"
method="POST"
class="form-favorito">

    <input
    type="hidden"
    name="idJuego"
    value="<?php echo $juego['idJuego']; ?>">

    <?php if(in_array((int) $juego['idJuego'], $misFavoritos)) { ?>

        <button
        type="submit"
        class="btn-favorito btn-favorito--activo">

            Quitar de mi perfil

        </button>

    <?php } else { ?>

        <button
        type="submit"
        class="btn-favorito">

            Guardar en mi perfil

        </button>

    <?php } ?>

</form>

<!-- Boton caracteristicas -->

<button
class="btn-detalles"

data-categoria="<?php echo $juego['categoria']; ?>"

data-subcategoria="<?php echo $juego['subcategoria']; ?>"

data-tipo="<?php echo $juego['tipo']; ?>"

data-clasificacion="PEGI <?php echo $juego['clasificacion']; ?>"

data-desarrollador="<?php echo $juego['desarrollador']; ?>"

data-distribuidora="<?php echo $juego['distribuidora']; ?>"

data-modojuego="<?php echo $juego['modoJuego']; ?>"

data-jugadores="<?php echo $juego['numJugador']; ?>"

data-tamano="<?php echo $juego['tamanoGB']; ?>"

data-version="<?php echo $juego['version']; ?>"

data-url="<?php echo $juego['urlOficial']; ?>"

>
Ver Características
</button>
    

</div>

<?php
}
?>

</div>

</div>

<!-- MODAL -->

<div id="mi-modal">

<div class="modal-contenido">

<span id="btn-cerrar-modal">&times;</span>

<h2 id="modal-titulo">Características</h2>

<div class="modal-detalles-grid">

<p><strong>Categoría:</strong>
<span id="det-categoria"></span></p>

<p><strong>Subcategoría:</strong>
<span id="det-subcategoria"></span></p>

<p><strong>Tipo:</strong>
<span id="det-tipo"></span></p>

<p><strong>Clasificación:</strong>
<span id="det-clasificacion"></span></p>

<p><strong>Desarrollador:</strong>
<span id="det-desarrollador"></span></p>

<p><strong>Distribuidora:</strong>
<span id="det-distribuidora"></span></p>

<p><strong>Modo de Juego:</strong>
<span id="det-modojuego"></span></p>

<p><strong>Jugadores:</strong>
<span id="det-jugadores"></span></p>

<p><strong>Tamaño:</strong>
<span id="det-tamano"></span> GB</p>

<p><strong>Versión:</strong>
<span id="det-version"></span></p>

<!-- ir a tienda -->

<br>

<a
id="det-url"
href="#"
target="_blank"
class="admin-btn">

Ir a la tienda oficial

</a>

</div>

</div>

</div>



<!-- Script -->


<script>

const botonesDetalles =
document.querySelectorAll(".btn-detalles");

const modal =
document.getElementById("mi-modal");

const btnCerrar =
document.getElementById("btn-cerrar-modal");

botonesDetalles.forEach(boton => {

    boton.onclick = function(){

        document.getElementById("det-categoria").textContent =
        boton.dataset.categoria;

        document.getElementById("det-subcategoria").textContent =
        boton.dataset.subcategoria;

        document.getElementById("det-tipo").textContent =
        boton.dataset.tipo;

        document.getElementById("det-clasificacion").textContent =
        boton.dataset.clasificacion;

        document.getElementById("det-desarrollador").textContent =
        boton.dataset.desarrollador;

        document.getElementById("det-distribuidora").textContent =
        boton.dataset.distribuidora;

        document.getElementById("det-modojuego").textContent =
        boton.dataset.modojuego;

        document.getElementById("det-jugadores").textContent =
        boton.dataset.jugadores;

        document.getElementById("det-tamano").textContent =
        boton.dataset.tamano;

        document.getElementById("det-version").textContent =
        boton.dataset.version;

        const tituloJuego =
        boton.parentElement.querySelector("h3").textContent;

        document.getElementById("modal-titulo").textContent =
        tituloJuego;

        document.getElementById("det-url").href =
        boton.dataset.url;

        modal.style.display = "flex";
    };

});

btnCerrar.onclick = function(){
    modal.style.display = "none";
}

window.onclick = function(e){
    if(e.target == modal){
        modal.style.display = "none";
    }
}

const selC = document.getElementById("sel-cat");
const selS = document.getElementById("sel-sub");


function filtrarJuegos()
{
    const plataforma =
    document.getElementById("sel-cat")
    .value
    .toLowerCase();

    const categoria =
    document.getElementById("sel-sub")
    .value
    .toLowerCase();

    const textoBusqueda =
    document.getElementById("txtBuscar")
    .value
    .toLowerCase();

    const juegos =
    document.querySelectorAll(".elemento-juego");

    juegos.forEach(juego => {

        const nombreJuego =
        juego.querySelector("h3")
        .textContent
        .toLowerCase();

        const categoriaJuego =
        juego.dataset.categoria
        .toLowerCase();

        const plataformasJuego =
        juego.dataset.plataforma
        .toLowerCase();

        const coincideCategoria =
        categoria === "todos" ||
        categoriaJuego === categoria;

        const coincidePlataforma =
        plataforma === "todos" ||
        plataformasJuego.includes(plataforma);

        const coincideBusqueda =
        nombreJuego.includes(textoBusqueda);

        if(
            coincideCategoria &&
            coincidePlataforma &&
            coincideBusqueda
        )
        {
            juego.style.display = "";
        }
        else
        {
            juego.style.display = "none";
        }

    });
}

document
.getElementById("sel-sub")
.addEventListener(
    "change",
    filtrarJuegos
);

document
.getElementById("sel-cat")
.addEventListener(
    "change",
    filtrarJuegos
);

document
.getElementById("txtBuscar")
.addEventListener(
    "keyup",
    filtrarJuegos
);

</script>

</body>
</html>