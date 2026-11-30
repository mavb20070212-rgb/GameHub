<?php

require_once("conexion.php");

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$fechaLanzamiento = $_POST['fechaLanzamiento'];
$sinopsis = $_POST['sinopsis'];
$modoJuego = $_POST['modoJuego'];
$rangoJugadores = $_POST['rangoJugadores'];
$tamanoGB = $_POST['tamanoGB'];
$version = $_POST['version'];

$idDesarrollador = $_POST['idDesarrollador'];
$idDistribuidora = $_POST['idDistribuidora'];
$tipos = $_POST['tipos'];
$idTipo = $tipos[0];
$idClasificacion = $_POST['idClasificacion'];

$idCategoria = $_POST['idCategoria'];
$idSubcategoria = $_POST['idSubcategoria'];

$rutaImagen = $_POST['rutaImagen'];
$urlOficial = $_POST['urlOficial'];

$sql = "INSERT INTO Juego
(
    nombre,
    descripcion,
    fechaLanzamiento,
    idDesarrollador,
    idDistribuidora,
    idTipo,
    idClasificacion,
    sinopsis,
    modoJuego,
    numJugador,
    tamanoGB,
    version,
    idCategoria,
    idSubcategoria,
    rutaImagen,
    urlOficial
)
VALUES
(
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)";

$params = array(
    $nombre,
    $descripcion,
    $fechaLanzamiento,
    $idDesarrollador,
    $idDistribuidora,
    $idTipo,
    $idClasificacion,
    $sinopsis,
    $modoJuego,
    $rangoJugadores,
    $tamanoGB,
    $version,
    $idCategoria,
    $idSubcategoria,
    $rutaImagen,
    $urlOficial
);
$stmt = sqlsrv_query($conn, $sql, $params);

if($stmt)
{
    $sqlId = "
    SELECT TOP 1 idJuego
    FROM Juego
    ORDER BY idJuego DESC
    ";

    $stmtId = sqlsrv_query($conn, $sqlId);

    $filaId = sqlsrv_fetch_array(
        $stmtId,
        SQLSRV_FETCH_ASSOC
    );

    $idJuego = $filaId['idJuego'];

    if(isset($_POST['plataformas']))
    {
        foreach($_POST['plataformas'] as $idPlataforma)
        {
            $sqlDisponibilidad = "
            INSERT INTO Disponibilidad
            (
                idJuego,
                idPlataforma,
                formato,
                estado
            )
            VALUES
            (
                ?, ?, ?, ?
            )";

            $paramsDisponibilidad = array(
                $idJuego,
                $idPlataforma,
                'Digital',
                1
            );

            sqlsrv_query(
                $conn,
                $sqlDisponibilidad,
                $paramsDisponibilidad
            );
        }
    }

    foreach($tipos as $idTipoSeleccionado)
{
    $sqlJuegoTipo = "
    INSERT INTO JuegoTipo
    (
        idJuego,
        idTipo
    )
    VALUES
    (
        ?, ?
    )";

    $paramsJuegoTipo = array(
        $idJuego,
        $idTipoSeleccionado
    );

    sqlsrv_query(
        $conn,
        $sqlJuegoTipo,
        $paramsJuegoTipo
    );
}

    header("Location: principal.php?juego=ok");
    exit();
}

else
{
?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Error GameHub</title>

<link rel="stylesheet" href="principal.css">

<style>

body{
    background:#1a1a2e;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    min-height:100dvh;
}

.error-panel{

    width:min(500px, calc(100% - 32px));

    background:#161623;

    border:1px solid #ff5b7f;

    border-radius:12px;

    padding:30px;

    text-align:center;
}

.error-panel h2{

    color:#ff5b7f;

    margin-bottom:15px;
}

.error-panel p{
    color:white;
    margin-bottom:20px;
}

</style>

</head>

<body>

<div class="error-panel">

    <h2>⚠ Error al registrar juego</h2>

    <p>
        No fue posible guardar la información.
    </p>

    <p>
        Revise los datos ingresados e inténtelo nuevamente.
    </p>

    <a href="juegos.php" class="admin-btn">
        Volver
    </a>

</div>

</body>

</html>
<?php
}






