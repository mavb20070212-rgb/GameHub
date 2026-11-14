<?php

session_start();

if(!isset($_SESSION['idUsuario']))
{
    header("Location: login.html");
    exit();
}

if(!$_SESSION['esAdmin'])
{
    echo "Acceso denegado";
    exit();
}

require_once("conexion.php");

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Registrar Juego | GameHub</title>

    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="principal.css">

</head>

<body>

    <div class="contenedor-juego">

    <div class="panel-juego">

            <div class="titulo-juego">

                <img
                src="Imagenes/logo1.png"
                alt="GameHub">

                <h1>Registrar Juego</h1>

            </div>

    <form action="registrar_juego.php" method="POST">

        <label>Nombre del Juego</label>
        <br>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Descripción</label>
        <br>
        <textarea name="descripcion" rows="4" cols="60"></textarea>
        <br><br>

        <label>Sinopsis</label>
        <br>
        <textarea name="sinopsis" rows="6" cols="60"></textarea>
        <br><br>

        <label>Fecha de Lanzamiento</label>
        <br>
        <input type="date" name="fechaLanzamiento">
        <br><br>

        <label>Versión</label>
        <br>
        <input type="text" name="version">
        <br><br>

        <label>Modo de Juego</label>
        <br>
        <input type="text" name="modoJuego">
        <br><br>

        <label>Rango de Jugadores</label>
        <input
        type="text"
        name="rangoJugadores"
        placeholder="Ej: 1-32">

        <label>Tamaño (GB)</label>
        <br>
        <input type="number"
               step="0.01"
               name="tamanoGB">
        <br><br>

        <label>Ruta Imagen</label>
        <br>
        <input type="text"
               name="rutaImagen"
               placeholder="Imagenes/godofwar.jpg">
        <br><br>

        <label>URL Oficial</label>
        <br>
        <input type="text"
               name="urlOficial"
               placeholder="https://www.playstation.com">
        <br><br>

        <label>Categoría</label>
        <br>

        <select name="idCategoria">

            <?php

            $sql = "SELECT * FROM Categoria ORDER BY nombre";
            $stmt = sqlsrv_query($conn, $sql);

            while($fila = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
                echo "<option value='".$fila['idCategoria']."'>"
                    .$fila['nombre'].
                    "</option>";
            }

            ?>

        </select>

        <br><br>

        <label>Subcategoría</label>
        <br>

        <select name="idSubcategoria">

            <?php

            $sql = "SELECT * FROM Subcategoria ORDER BY nombre";
            $stmt = sqlsrv_query($conn, $sql);

            while($fila = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
                echo "<option value='".$fila['idSubcategoria']."'>"
                    .$fila['nombre'].
                    "</option>";
            }

            ?>

        </select>

        <br><br>

        <label>Tipos</label>

<div class="plataformas-grid">

<?php

$sql = "SELECT * FROM Tipo ORDER BY nombre";

$stmt = sqlsrv_query($conn, $sql);

while($fila = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
{
?>

<label>

    <input
    type="checkbox"
    name="tipos[]"
    value="<?php echo $fila['idTipo']; ?>">

    <?php echo $fila['nombre']; ?>

</label>

<?php
}
?>

</div>

<br><br>

        <label>Clasificación</label>
        <br>

        <select name="idClasificacion">

            <?php

            $sql = "SELECT * FROM Clasificacion ORDER BY codigo";
            $stmt = sqlsrv_query($conn, $sql);

            while($fila = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
                echo "<option value='".$fila['idClasificacion']."'>PEGI "
                    .$fila['codigo'].
                    "</option>";
            }

            ?>

        </select>

        <br><br>

        <label>Desarrollador</label>
        <br>

        <select name="idDesarrollador">

            <?php

            $sql = "SELECT * FROM Desarrollador ORDER BY nombre";
            $stmt = sqlsrv_query($conn, $sql);

            while($fila = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
                echo "<option value='".$fila['idDesarrollador']."'>"
                    .$fila['nombre'].
                    "</option>";
            }

            ?>

        </select>

        <br><br>

        <label>Distribuidora</label>
        <br>

        <select name="idDistribuidora">

            <?php

            $sql = "SELECT * FROM Distribuidora ORDER BY nombre";
            $stmt = sqlsrv_query($conn, $sql);

            while($fila = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
                echo "<option value='".$fila['idDistribuidora']."'>"
                    .$fila['nombre'].
                    "</option>";
            }

            ?>

        </select>

        <br><br>

        <h3>Plataformas Disponibles</h3>

        <div class="plataformas-grid">

<?php

$sqlPlataformas =
"SELECT *
 FROM Plataforma
 ORDER BY nombre";

$stmtPlataformas =
sqlsrv_query(
    $conn,
    $sqlPlataformas
);

while(
    $plataforma =
    sqlsrv_fetch_array(
        $stmtPlataformas,
        SQLSRV_FETCH_ASSOC
    )
)
{
?>

<label>

    <input
    type="checkbox"
    name="plataformas[]"
    value="<?php echo $plataforma['idPlataforma']; ?>">

    <?php echo $plataforma['nombre']; ?>

</label>

<?php
}
?>

</div>

<br><br>

            <button
            type="submit"
            class="btn-guardar">

            Guardar Juego

</button>

</form>

</div>

</div>

</body>
</html>