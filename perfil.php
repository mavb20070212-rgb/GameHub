<?php

session_start();

if(!isset($_SESSION['idUsuario']))
{
    header("Location: login.html");
    exit();
}

require_once("conexion.php");

$idUsuario = $_SESSION['idUsuario'];

function texto($valor)
{
    return htmlspecialchars($valor === null ? "" : $valor, ENT_QUOTES, "UTF-8");
}

function fechaTexto($valor, $formato = "d/m/Y")
{
    if($valor instanceof DateTime)
    {
        return $valor->format($formato);
    }

    return "Sin fecha";
}

function inicial($texto)
{
    if($texto === null || $texto === "")
    {
        return "?";
    }

    if(function_exists("mb_substr"))
    {
        return mb_strtoupper(mb_substr($texto, 0, 1, "UTF-8"), "UTF-8");
    }

    return strtoupper(substr($texto, 0, 1));
}

/* ---------------- Datos del usuario ---------------- */

$sqlUsuario = "SELECT idUsuario,
                      nombre,
                      apellidos,
                      correo,
                      paisResidencia,
                      estado,
                      usuario,
                      fechaRegistro
               FROM Usuario
               WHERE idUsuario = ?";

$stmtUsuario = sqlsrv_query($conn, $sqlUsuario, array($idUsuario));

$usuario = $stmtUsuario
    ? sqlsrv_fetch_array($stmtUsuario, SQLSRV_FETCH_ASSOC)
    : null;

if(!$usuario)
{
    header("Location: logout.php");
    exit();
}

/* ---------------- Juegos guardados (Favorito) ---------------- */

$sqlFavoritos = "SELECT F.idFavorito,
                        F.fechaRegistro,
                        F.notas,
                        J.idJuego,
                        J.nombre,
                        J.descripcion,
                        J.rutaImagen,
                        C.nombre AS categoria
                 FROM Favorito F
                 INNER JOIN Juego J
                 ON F.idJuego = J.idJuego
                 LEFT JOIN Categoria C
                 ON J.idCategoria = C.idCategoria
                 WHERE F.idUsuario = ?
                 ORDER BY F.fechaRegistro DESC";

$stmtFavoritos = sqlsrv_query($conn, $sqlFavoritos, array($idUsuario));

$favoritos = array();

if($stmtFavoritos)
{
    while($fila = sqlsrv_fetch_array($stmtFavoritos, SQLSRV_FETCH_ASSOC))
    {
        $favoritos[] = $fila;
    }
}

/* ---------------- Reseñas escritas ---------------- */

$totalResenas = 0;

$stmtResenas = sqlsrv_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM Resena
     WHERE idUsuario = ?",
    array($idUsuario)
);

if($stmtResenas)
{
    $filaResenas = sqlsrv_fetch_array($stmtResenas, SQLSRV_FETCH_ASSOC);

    if($filaResenas)
    {
        $totalResenas = (int) $filaResenas['total'];
    }
}

$nombreCompleto = trim($usuario['nombre'] . " " . $usuario['apellidos']);

?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mi perfil | GameHub</title>

<link rel="stylesheet" href="estilos.css">
<link rel="stylesheet" href="principal.css">

</head>

<body>

<div id="seccion-catalogo">

<header>

    <div class="logo-header">

        <img
        src="Imagenes/logo1.png"
        alt="Logo GameHub"
        class="logo-personalizado">

        <h2>GAMEHUB</h2>

    </div>

    <div class="usuario-panel">

        <a href="principal.php" class="admin-btn">
            Catálogo
        </a>

        <a href="logout.php" class="admin-btn">
            Cerrar sesión
        </a>

    </div>

</header>

<main class="perfil">

    <section class="perfil-cabecera">

        <div class="perfil-avatar">
            <?php echo texto(inicial($usuario['nombre'])); ?>
        </div>

        <div class="perfil-identidad">

            <h1><?php echo texto($nombreCompleto); ?></h1>

            <p>
                @<?php echo texto($usuario['usuario']); ?>
                &middot;
                <?php echo texto($usuario['correo']); ?>
            </p>

        </div>

        <div class="perfil-stats">

            <div class="perfil-stat">

                <b><?php echo count($favoritos); ?></b>

                <span>Juegos guardados</span>

            </div>

            <div class="perfil-stat">

                <b><?php echo $totalResenas; ?></b>

                <span>Reseñas</span>

            </div>

        </div>

    </section>

    <div class="perfil-columnas">

        <section class="perfil-panel perfil-datos">

            <h2>Datos de la cuenta</h2>

            <dl>

                <div>

                    <dt>Nombre</dt>

                    <dd><?php echo texto($nombreCompleto); ?></dd>

                </div>

                <div>

                    <dt>Usuario</dt>

                    <dd><?php echo texto($usuario['usuario']); ?></dd>

                </div>

                <div>

                    <dt>Correo</dt>

                    <dd><?php echo texto($usuario['correo']); ?></dd>

                </div>

                <div>

                    <dt>País</dt>

                    <dd>

                        <?php
                        echo texto(
                            $usuario['paisResidencia'] !== null &&
                            $usuario['paisResidencia'] !== ""
                                ? $usuario['paisResidencia']
                                : "Sin registrar"
                        );
                        ?>

                    </dd>

                </div>

                <div>

                    <dt>Estado</dt>

                    <dd><?php echo texto($usuario['estado']); ?></dd>

                </div>

                <div>

                    <dt>Miembro desde</dt>

                    <dd><?php echo texto(fechaTexto($usuario['fechaRegistro'])); ?></dd>

                </div>

            </dl>

        </section>

        <section class="perfil-panel">

            <h2>Juegos guardados</h2>

            <?php if(count($favoritos) === 0) { ?>

                <p class="perfil-vacio">
                    Todavía no tienes juegos guardados.
                    Explora el <a href="principal.php">catálogo</a> y guarda los que te interesen.
                </p>

            <?php } else { ?>

                <div class="perfil-juegos-grid">

                <?php foreach($favoritos as $favorito) { ?>

                    <article class="perfil-juego">

                        <?php if(!empty($favorito['rutaImagen'])) { ?>

                            <img
                            src="<?php echo texto($favorito['rutaImagen']); ?>"
                            alt="<?php echo texto($favorito['nombre']); ?>">

                        <?php } else { ?>

                            <div class="perfil-juego__inicial">
                                <?php echo texto(inicial($favorito['nombre'])); ?>
                            </div>

                        <?php } ?>

                        <div class="perfil-juego__info">

                            <h3><?php echo texto($favorito['nombre']); ?></h3>

                            <?php if(!empty($favorito['categoria'])) { ?>

                                <span class="tag">
                                    <?php echo texto($favorito['categoria']); ?>
                                </span>

                            <?php } ?>

                            <p>
                                <?php
                                echo texto(
                                    $favorito['descripcion'] !== null
                                        ? $favorito['descripcion']
                                        : "Sin descripción registrada."
                                );
                                ?>
                            </p>

                            <?php if(!empty($favorito['notas'])) { ?>

                                <p class="perfil-juego__notas">
                                    <strong>Nota:</strong>
                                    <?php echo texto($favorito['notas']); ?>
                                </p>

                            <?php } ?>

                            <small>
                                Guardado el
                                <?php echo texto(fechaTexto($favorito['fechaRegistro'])); ?>
                            </small>

                        </div>

                    </article>

                <?php } ?>

                </div>

            <?php } ?>

        </section>

    </div>

</main>

</div>

</body>
</html>
