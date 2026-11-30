<?php

session_start();

if(!isset($_SESSION['idUsuario']))
{
    header("Location: login.html");
    exit();
}

require_once("conexion.php");

$idUsuario = (int) $_SESSION['idUsuario'];

$idJuego = isset($_POST['idJuego'])
    ? (int) $_POST['idJuego']
    : 0;

$accion = isset($_POST['accion'])
    ? $_POST['accion']
    : "guardar";

if($idJuego <= 0)
{
    header("Location: principal.php");
    exit();
}

/* El juego tiene que existir antes de reseñarlo */

$stmtJuego = sqlsrv_query(
    $conn,
    "SELECT idJuego FROM Juego WHERE idJuego = ?",
    array($idJuego)
);

$juego = $stmtJuego
    ? sqlsrv_fetch_array($stmtJuego, SQLSRV_FETCH_ASSOC)
    : null;

if(!$juego)
{
    header("Location: principal.php");
    exit();
}

/* Eliminar la reseña propia */

if($accion === "eliminar")
{
    sqlsrv_query(
        $conn,
        "DELETE FROM Resena
         WHERE idUsuario = ?
         AND idJuego = ?",
        array($idUsuario, $idJuego)
    );

    header("Location: principal.php?resena=eliminada&ver=" . $idJuego);
    exit();
}

/* Datos del formulario */

$titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : "";
$comentario = isset($_POST['comentario']) ? trim($_POST['comentario']) : "";
$calificacion = isset($_POST['calificacion']) ? (int) $_POST['calificacion'] : 0;

$recomendado = (
    isset($_POST['recomendado']) &&
    $_POST['recomendado'] === "1"
) ? 1 : 0;

if($calificacion < 1 || $calificacion > 5 || $comentario === "")
{
    header("Location: principal.php?resena=error&ver=" . $idJuego);
    exit();
}

if(function_exists("mb_substr"))
{
    $titulo = mb_substr($titulo, 0, 100, "UTF-8");
    $comentario = mb_substr($comentario, 0, 1000, "UTF-8");
}
else
{
    $titulo = substr($titulo, 0, 100);
    $comentario = substr($comentario, 0, 1000);
}

if($titulo === "")
{
    $titulo = "Reseña de " . (isset($_SESSION['usuario']) ? $_SESSION['usuario'] : "jugador");
}

/* Una reseña por usuario y juego: si ya existe, se actualiza */

$stmtPropia = sqlsrv_query(
    $conn,
    "SELECT idResena
     FROM Resena
     WHERE idUsuario = ?
     AND idJuego = ?",
    array($idUsuario, $idJuego)
);

$propia = $stmtPropia
    ? sqlsrv_fetch_array($stmtPropia, SQLSRV_FETCH_ASSOC)
    : null;

if($propia)
{
    $stmtGuardar = sqlsrv_query(
        $conn,
        "UPDATE Resena
         SET titulo = ?,
             comentario = ?,
             calificacion = ?,
             recomendado = ?,
             fechaResena = GETDATE()
         WHERE idResena = ?",
        array(
            $titulo,
            $comentario,
            $calificacion,
            $recomendado,
            (int) $propia['idResena']
        )
    );

    $estado = $stmtGuardar ? "actualizada" : "error";
}
else
{
    $stmtGuardar = sqlsrv_query(
        $conn,
        "INSERT INTO Resena
        (
            titulo,
            comentario,
            calificacion,
            recomendado,
            idUsuario,
            idJuego
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?
        )",
        array(
            $titulo,
            $comentario,
            $calificacion,
            $recomendado,
            $idUsuario,
            $idJuego
        )
    );

    $estado = $stmtGuardar ? "guardada" : "error";
}

header("Location: principal.php?resena=" . $estado . "&ver=" . $idJuego);
exit();

?>
