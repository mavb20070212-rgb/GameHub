<?php

session_start();

require_once("conexion.php");

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT *
        FROM Usuario
        WHERE correo = ?
        AND contrasena = ?";

$params = array(
    $correo,
    $contrasena
);

$stmt = sqlsrv_query($conn, $sql, $params);

if($stmt && sqlsrv_has_rows($stmt))
{
    $usuario = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    $sqlAdmin = "SELECT *
             FROM Administrador
             WHERE idUsuario = ?";

    $paramsAdmin = array(
        $usuario['idUsuario']
    );

    $stmtAdmin = sqlsrv_query(
        $conn,
        $sqlAdmin,
        $paramsAdmin
    );

    if($stmtAdmin && sqlsrv_has_rows($stmtAdmin))
    {
        $_SESSION['esAdmin'] = true;
    }
    else
    {
        $_SESSION['esAdmin'] = false;
    }

    $_SESSION['idUsuario'] = $usuario['idUsuario'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['usuario'] = $usuario['usuario'];

    header("Location: principal.php");
    exit();
}
else
{
?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Error de Inicio de Sesión</title>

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

.error-login{

    width:min(450px, calc(100% - 32px));

    background:#161623;

    border:1px solid #ff5b7f;

    border-radius:12px;

    padding:30px;

    text-align:center;

    box-shadow:
        0 0 10px rgba(255,91,127,.3);
}

.error-login h2{

    color:#ff5b7f;

    margin-bottom:15px;
}

.error-login p{

    color:white;

    margin-bottom:20px;
}

</style>

</head>

<body>

<div class="error-login">

    <h2>⚠ Inicio de sesión fallido</h2>

    <p>
        Correo o contraseña incorrectos.
    </p>

    <a href="login.html" class="admin-btn">
        Intentar nuevamente
    </a>

</div>

</body>

</html>
<?php
}

?>