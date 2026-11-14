<?php

session_start();

if(!isset($_SESSION['idUsuario']))
{
    header("Location: login.html");
    exit();
}

require_once("conexion.php");

$idUsuario = $_SESSION['idUsuario'];

$idJuego = isset($_POST['idJuego'])
    ? (int) $_POST['idJuego']
    : 0;

if($idJuego <= 0)
{
    header("Location: principal.php");
    exit();
}

/* El juego tiene que existir antes de guardarlo */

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

/* ¿Ya está guardado por este usuario? */

$stmtFavorito = sqlsrv_query(
    $conn,
    "SELECT idFavorito
     FROM Favorito
     WHERE idUsuario = ?
     AND idJuego = ?",
    array($idUsuario, $idJuego)
);

$favorito = $stmtFavorito
    ? sqlsrv_fetch_array($stmtFavorito, SQLSRV_FETCH_ASSOC)
    : null;

if($favorito)
{
    $stmtBorrar = sqlsrv_query(
        $conn,
        "DELETE FROM Favorito WHERE idFavorito = ?",
        array((int) $favorito['idFavorito'])
    );

    header(
        "Location: principal.php?favorito=" .
        ($stmtBorrar ? "quitado" : "error")
    );

    exit();
}

$stmtGuardar = sqlsrv_query(
    $conn,
    "INSERT INTO Favorito
    (
        fechaRegistro,
        notas,
        idUsuario,
        idJuego
    )
    VALUES
    (
        GETDATE(),
        '',
        ?,
        ?
    )",
    array($idUsuario, $idJuego)
);

header(
    "Location: principal.php?favorito=" .
    ($stmtGuardar ? "guardado" : "error")
);

exit();

?>
