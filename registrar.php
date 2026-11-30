<?php

require_once("conexion.php");

$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$usuario = $_POST['usuario'];
$correo = $_POST['correo'];
$paisResidencia = $_POST['paisResidencia'];
$estado = $_POST['estado'];
$contrasena = $_POST['contrasena'];

$sql = "INSERT INTO Usuario
(
    nombre,
    apellidos,
    correo,
    paisResidencia,
    estado,
    usuario,
    contrasena
)
VALUES
(
    ?, ?, ?, ?, ?, ?, ?
)";

$params = array(
    $nombre,
    $apellidos,
    $correo,
    $paisResidencia,
    $estado,
    $usuario,
    $contrasena
);

$stmt = sqlsrv_query($conn, $sql, $params);

if($stmt)
{
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">

<title>Registro Exitoso</title>

<link rel="stylesheet" href="estilos.css">

<style>

body{
    background:#1a1a2e;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    min-height:100dvh;
}

.mensaje-exito{
    background:#161623;
    border:1px solid #8b7cf6;
    border-radius:12px;
    padding:30px;
    width:min(400px, calc(100% - 32px));
    text-align:center;

    box-shadow:
        0 0 10px rgba(139,124,246,.4);
}

.mensaje-exito h2{
    color:#8b7cf6;
    margin-bottom:15px;
}

.mensaje-exito p{
    color:white;
    margin-bottom:20px;
}

.spinner{
    width:40px;
    height:40px;
    border:4px solid #333;
    border-top:4px solid #8b7cf6;
    border-radius:50%;
    margin:0 auto 20px auto;
    animation:girar 1s linear infinite;
}

@keyframes girar{
    from{
        transform:rotate(0deg);
    }

    to{
        transform:rotate(360deg);
    }
}

</style>

<meta http-equiv="refresh" content="3;url=login.html">

</head>
<body>

<div class="mensaje-exito">

    <div class="spinner"></div>

    <h2>✅ Registro Exitoso</h2>

    <p>
        El usuario fue registrado correctamente.
    </p>

    <p>
        Redirigiendo al inicio de sesión...
    </p>

</div>

</body>
</html>
<?php
}

else
{
    echo "<pre>";
    print_r(sqlsrv_errors());
    echo "</pre>";
}

?>