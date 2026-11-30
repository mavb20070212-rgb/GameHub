<?php
session_start();

if(!isset($_SESSION['idUsuario']))
{
    header("Location: login.html");
    exit();
}

require_once("conexion.php");

$idUsuario = (int) $_SESSION['idUsuario'];
$esAdmin = !empty($_SESSION['esAdmin']);
$usuarioSesion = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : "";

function h($valor)
{
    return htmlspecialchars($valor === null ? "" : (string) $valor, ENT_QUOTES, "UTF-8");
}

/* ---------------- Favoritos del usuario ---------------- */

$misFavoritos = array();

$stmtMisFavoritos = sqlsrv_query(
    $conn,
    "SELECT idJuego
     FROM Favorito
     WHERE idUsuario = ?",
    array($idUsuario)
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

/* ---------------- Reseñas: resumen por juego ---------------- */

$resumenResenas = array();

$stmtResumen = sqlsrv_query(
    $conn,
    "SELECT idJuego,
            COUNT(*) AS total,
            AVG(CAST(calificacion AS FLOAT)) AS promedio
     FROM Resena
     GROUP BY idJuego"
);

if($stmtResumen)
{
    while($filaResumen = sqlsrv_fetch_array($stmtResumen, SQLSRV_FETCH_ASSOC))
    {
        $resumenResenas[(int) $filaResumen['idJuego']] = array(
            "total" => (int) $filaResumen['total'],
            "promedio" => round((float) $filaResumen['promedio'], 1)
        );
    }
}

/* ---------------- Reseñas: listado para el panel ---------------- */

$resenasPorJuego = array();

$stmtResenas = sqlsrv_query(
    $conn,
    "SELECT R.idResena,
            R.idJuego,
            R.idUsuario,
            R.titulo,
            R.comentario,
            R.calificacion,
            R.recomendado,
            R.fechaResena,
            U.usuario,
            U.nombre
     FROM Resena R
     INNER JOIN Usuario U
     ON U.idUsuario = R.idUsuario
     ORDER BY R.fechaResena DESC"
);

if($stmtResenas)
{
    while($filaResena = sqlsrv_fetch_array($stmtResenas, SQLSRV_FETCH_ASSOC))
    {
        $idJuegoResena = (int) $filaResena['idJuego'];

        if(!isset($resenasPorJuego[$idJuegoResena]))
        {
            $resenasPorJuego[$idJuegoResena] = array();
        }

        $resenasPorJuego[$idJuegoResena][] = array(
            "idResena" => (int) $filaResena['idResena'],
            "usuario" => $filaResena['usuario'],
            "nombre" => $filaResena['nombre'],
            "titulo" => $filaResena['titulo'],
            "comentario" => $filaResena['comentario'],
            "calificacion" => (int) $filaResena['calificacion'],
            "recomendado" => (bool) $filaResena['recomendado'],
            "fecha" => $filaResena['fechaResena'] instanceof DateTime
                ? $filaResena['fechaResena']->format("d/m/Y")
                : "Sin fecha",
            "propia" => ((int) $filaResena['idUsuario'] === $idUsuario)
        );
    }
}

$datosResenas = json_encode(
    (object) $resenasPorJuego,
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_INVALID_UTF8_SUBSTITUTE
);

$datosUsuario = json_encode(
    $usuarioSesion,
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT
);

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GameHub</title>
<meta name="theme-color" content="#0b0b16">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">
<link rel="stylesheet" href="principal.css">

</head>

<body>

<a class="saltar" href="#catalogo">Saltar al catálogo</a>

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

<?php if(isset($_GET['resena']) && $_GET['resena'] == "guardada") { ?>

<div class="mensaje-exito">
    ✍️ Tu reseña se publicó.
</div>

<?php } ?>

<?php if(isset($_GET['resena']) && $_GET['resena'] == "actualizada") { ?>

<div class="mensaje-exito">
    ✍️ Tu reseña se actualizó.
</div>

<?php } ?>

<?php if(isset($_GET['resena']) && $_GET['resena'] == "eliminada") { ?>

<div class="mensaje-exito">
    🗑️ Tu reseña se eliminó.
</div>

<?php } ?>

<?php if(isset($_GET['resena']) && $_GET['resena'] == "error") { ?>

<div class="mensaje-error">
    No fue posible guardar tu reseña. Revisa la calificación y el comentario.
</div>

<?php } ?>

<header>

    <div class="logo-header">

        <img
        src="Imagenes/logo1.png"
        alt="Logo GameHub"
        class="logo-personalizado">

        <h1>GAMEHUB</h1>

    </div>

    <div class="usuario-panel">

    <span>
        Hola,
        <b class="usuario-nombre">
            <?php echo h($usuarioSesion); ?>
        </b>
    </span>

    <a href="perfil.php" class="admin-btn">
        Mi perfil
    </a>

    <a href="logout.php" class="admin-btn">
        Cerrar sesión
    </a>

    <?php if($esAdmin) { ?>

    <a href="juegos.php" class="admin-btn">
        Añadir Juego
    </a>

    <?php } ?>

</div>

</header>

<div class="filtros">

    <div class="contenedor-busqueda">

        <label for="txtBuscar">Buscar</label>

        <input
        type="text"
        id="txtBuscar"
        placeholder="Nombre del juego…">

    </div>

    <div>

        <label for="sel-cat">Plataforma</label>

        <select id="sel-cat">
            <option value="todos">Todas</option>

            <?php

            $sqlPlataformas = "SELECT nombre FROM Plataforma ORDER BY idPlataforma";

            $stmtPlataformas = sqlsrv_query($conn, $sqlPlataformas);

            if($stmtPlataformas)
            {
                while($plataformaFiltro = sqlsrv_fetch_array(
                    $stmtPlataformas,
                    SQLSRV_FETCH_ASSOC))
                {
                    ?>

                    <option value="<?php echo h(strtolower($plataformaFiltro['nombre'])); ?>">
                        <?php echo h($plataformaFiltro['nombre']); ?>
                    </option>

                    <?php
                }
            }

            ?>

        </select>
    </div>

    <div>

        <label for="sel-sub">Categoría</label>

        <select id="sel-sub">

            <option value="todos">Todas</option>

            <?php

            $sqlCategorias = "SELECT nombre FROM Categoria ORDER BY nombre";

            $stmtCategorias = sqlsrv_query($conn, $sqlCategorias);

            if($stmtCategorias)
            {
                while($categoria = sqlsrv_fetch_array(
                    $stmtCategorias,
                    SQLSRV_FETCH_ASSOC))
                {
                    ?>

                    <option value="<?php echo h(strtolower($categoria['nombre'])); ?>">
                        <?php echo h($categoria['nombre']); ?>
                    </option>

                    <?php
                }
            }

            ?>

        </select>
    </div>

</div>

<div class="grid" id="catalogo" tabindex="-1">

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

$listaPlataformas = array();

while($juego = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
{
    $idJuego = (int) $juego['idJuego'];

    $resumen = isset($resumenResenas[$idJuego])
        ? $resumenResenas[$idJuego]
        : null;

    $listaPlataformas = array();

    if(!empty($juego['plataformas']))
    {
        $listaPlataformas = explode(" ", $juego['plataformas']);
    }
?>

    <article
    class="card elemento-juego"
    data-idjuego="<?php echo $idJuego; ?>"
    data-nombre="<?php echo h($juego['nombre']); ?>"
    data-categoria="<?php echo h(strtolower($juego['categoria'])); ?>"
    data-plataforma="<?php echo h(strtolower($juego['plataformas'] ?? '')); ?>">

        <div class="card__media">

            <img
                src="<?php echo h($juego['rutaImagen']); ?>"
                alt="<?php echo h($juego['nombre']); ?>"
                loading="lazy">

        </div>

        <div class="card__top">

            <h2>
                <?php echo h($juego['nombre']); ?>
            </h2>

            <button
            type="button"
            class="card__rating<?php echo $resumen ? '' : ' card__rating--vacia'; ?>"
            data-idjuego="<?php echo $idJuego; ?>"
            aria-label="Ver reseñas de <?php echo h($juego['nombre']); ?>">

                <span class="card__rating-star" aria-hidden="true">★</span>

                <?php if($resumen) { ?>

                    <b><?php echo number_format($resumen['promedio'], 1, ',', ''); ?></b>
                    <span class="card__rating-total">(<?php echo $resumen['total']; ?>)</span>

                <?php } else { ?>

                    <span class="card__rating-total">Sin reseñas</span>

                <?php } ?>

            </button>

        </div>

        <p class="card__desc">
            <?php echo h($juego['descripcion']); ?>
        </p>

        <div class="plataformas-card">

        <?php foreach($listaPlataformas as $plataforma) { ?>

            <span class="tag-plataforma">
                <?php echo h($plataforma); ?>
            </span>

        <?php } ?>

        </div>

        <div class="card__tags">

            <span class="tag">
                <?php echo h($juego['categoria']); ?>
            </span>

            <span class="tag">
                <?php echo h($juego['subcategoria']); ?>
            </span>

        </div>

        <div class="card__actions">

            <form
            action="favorito.php"
            method="POST"
            class="form-favorito">

                <input
                type="hidden"
                name="idJuego"
                value="<?php echo $idJuego; ?>">

                <?php if(in_array($idJuego, $misFavoritos)) { ?>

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

            <button
            type="button"
            class="btn-detalles"
            data-idjuego="<?php echo $idJuego; ?>"
            data-titulo="<?php echo h($juego['nombre']); ?>"
            data-imagen="<?php echo h($juego['rutaImagen']); ?>"
            data-sinopsis="<?php echo h($juego['sinopsis']); ?>"
            data-genero="<?php echo h($juego['descripcion']); ?>"
            data-categoria="<?php echo h($juego['categoria']); ?>"
            data-subcategoria="<?php echo h($juego['subcategoria']); ?>"
            data-tipo="<?php echo h($juego['tipo']); ?>"
            data-clasificacion="PEGI <?php echo h($juego['clasificacion']); ?>"
            data-desarrollador="<?php echo h($juego['desarrollador']); ?>"
            data-distribuidora="<?php echo h($juego['distribuidora']); ?>"
            data-modojuego="<?php echo h($juego['modoJuego']); ?>"
            data-jugadores="<?php echo h($juego['numJugador']); ?>"
            data-tamano="<?php echo number_format((float) $juego['tamanoGB'], 2, ',', ''); ?> GB"
            data-version="<?php echo h($juego['version']); ?>"
            data-url="<?php echo h($juego['urlOficial']); ?>">

                Ficha del juego

            </button>

        </div>

    </article>

<?php
}
?>

</div>

</div>

<!-- FICHA DEL JUEGO -->

<div id="modal-ficha" class="modal" aria-hidden="true">

    <div class="modal__panel modal__panel--ficha" role="dialog" aria-modal="true" aria-labelledby="ficha-titulo">

        <button type="button" class="modal__close" data-cerrar="modal-ficha" aria-label="Cerrar">
            &times;
        </button>

        <div class="ficha">

            <figure class="ficha__media">
                <img id="ficha-imagen" src="" alt="">
            </figure>

            <div class="ficha__cuerpo">

                <div class="ficha__tags" id="ficha-tags"></div>

                <h2 id="ficha-titulo">Ficha del juego</h2>

                <button type="button" class="ficha__rating" id="ficha-rating">
                    <span class="ficha__rating-star" aria-hidden="true">★</span>
                    <span id="ficha-rating-texto">Sin reseñas</span>
                </button>

                <p class="ficha__lead" id="ficha-sinopsis"></p>

                <dl class="ficha__datos" id="ficha-datos"></dl>

                <a
                id="det-url"
                href="#"
                target="_blank"
                rel="noopener"
                class="modal__link">

                    Ir a la tienda oficial

                </a>

            </div>

        </div>

    </div>

</div>

<!-- RESEÑAS -->

<div id="modal-resenas" class="modal" aria-hidden="true">

    <div class="modal__panel" role="dialog" aria-modal="true" aria-labelledby="res-titulo">

        <button type="button" class="modal__close" data-cerrar="modal-resenas" aria-label="Cerrar">
            &times;
        </button>

        <div class="res-head">

            <div>
                <h2 id="res-titulo">Reseñas</h2>
                <p id="res-total">Sin reseñas</p>
            </div>

            <div class="res-score">
                <b id="res-promedio">—</b>
                <span>de 5</span>
            </div>

        </div>

        <div class="res-bars" id="res-barras"></div>

        <div class="res-list" id="res-lista"></div>

        <form id="res-form" class="res-form" action="resena.php" method="POST">

            <input type="hidden" name="idJuego" id="res-idjuego" value="">

            <h3 id="res-form-titulo">Escribe tu reseña</h3>

            <div class="star-input" role="radiogroup" aria-label="Tu calificación">

                <input type="radio" name="calificacion" id="cal-5" value="5" required>
                <label for="cal-5" title="5 estrellas">★</label>

                <input type="radio" name="calificacion" id="cal-4" value="4">
                <label for="cal-4" title="4 estrellas">★</label>

                <input type="radio" name="calificacion" id="cal-3" value="3">
                <label for="cal-3" title="3 estrellas">★</label>

                <input type="radio" name="calificacion" id="cal-2" value="2">
                <label for="cal-2" title="2 estrellas">★</label>

                <input type="radio" name="calificacion" id="cal-1" value="1">
                <label for="cal-1" title="1 estrella">★</label>

            </div>

            <label class="res-field">
                <span>Título</span>
                <input
                type="text"
                name="titulo"
                class="res-input"
                maxlength="100"
                placeholder="En una línea, ¿qué te pareció?"
                autocomplete="off"
                required>
            </label>

            <label class="res-field">
                <span>Tu reseña</span>
                <textarea
                name="comentario"
                class="res-textarea"
                maxlength="1000"
                placeholder="Cuenta lo que te gustó y lo que no…"
                autocomplete="off"
                required></textarea>
            </label>

            <label class="res-check">
                <input type="checkbox" name="recomendado" value="1" checked>
                Lo recomiendo
            </label>

            <div class="res-actions">

                <button type="submit" class="res-submit" id="res-submit">
                    Publicar reseña
                </button>

                <span class="res-hint">Máximo 1000 caracteres.</span>

            </div>

        </form>

    </div>

</div>

<script>

const RESENAS = <?php echo $datosResenas; ?>;
const USUARIO_ACTUAL = <?php echo $datosUsuario; ?>;

const modalFicha = document.getElementById("modal-ficha");
const modalResenas = document.getElementById("modal-resenas");

function abrirModal(modal)
{
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    document.body.classList.add("sin-scroll");
}

function cerrarModal(modal)
{
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");

    if(!document.querySelector(".modal.is-open"))
    {
        document.body.classList.remove("sin-scroll");
    }
}

function esc(valor)
{
    return String(valor === null || valor === undefined ? "" : valor).replace(
        /[&<>"']/g,
        caracter => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#39;"
        })[caracter]
    );
}

function estrellas(nota)
{
    let html = '<span class="stars" aria-label="' + nota + ' de 5 estrellas">';

    for(let i = 1; i <= 5; i++)
    {
        html += i <= nota ? "★" : '<span class="off">★</span>';
    }

    return html + "</span>";
}

/* ---------------- Ficha del juego ---------------- */

const fichaImagen = document.getElementById("ficha-imagen");
const fichaTags = document.getElementById("ficha-tags");
const fichaRating = document.getElementById("ficha-rating");
const fichaRatingTexto = document.getElementById("ficha-rating-texto");
const fichaSinopsis = document.getElementById("ficha-sinopsis");
const fichaDatos = document.getElementById("ficha-datos");

function fichaJuego(idJuego)
{
    return document.querySelector('.elemento-juego[data-idjuego="' + idJuego + '"]');
}

function abrirFicha(boton)
{
    const id = boton.dataset.idjuego;
    const lista = RESENAS[String(id)] || [];

    document.getElementById("ficha-titulo").textContent = boton.dataset.titulo;

    fichaImagen.src = boton.dataset.imagen;
    fichaImagen.alt = boton.dataset.titulo;

    fichaTags.innerHTML =
        '<span class="tag">' + esc(boton.dataset.categoria) + "</span>" +
        '<span class="tag">' + esc(boton.dataset.subcategoria) + "</span>";

    if(lista.length === 0)
    {
        fichaRatingTexto.textContent = "Todavía sin reseñas. Sé el primero.";
    }
    else
    {
        const promedio = lista.reduce(function(total, resena)
        {
            return total + resena.calificacion;
        }, 0) / lista.length;

        fichaRatingTexto.innerHTML =
            "<b>" + promedio.toFixed(1).replace(".", ",") + "</b> de 5 · " +
            (lista.length === 1 ? "1 reseña" : lista.length + " reseñas");
    }

    fichaRating.dataset.idjuego = id;

    const sinopsis = (boton.dataset.sinopsis || "").trim();

    fichaSinopsis.textContent = sinopsis !== ""
        ? sinopsis
        : (boton.dataset.genero || "");

    const datos = [
        ["Desarrollador", boton.dataset.desarrollador],
        ["Distribuidora", boton.dataset.distribuidora],
        ["Género", boton.dataset.genero],
        ["Tipo", boton.dataset.tipo],
        ["Clasificación", boton.dataset.clasificacion],
        ["Modo de juego", boton.dataset.modojuego],
        ["Jugadores", boton.dataset.jugadores],
        ["Tamaño", boton.dataset.tamano],
        ["Versión", boton.dataset.version]
    ];

    fichaDatos.innerHTML = datos
        .filter(function(dato)
        {
            return dato[1] !== undefined && String(dato[1]).trim() !== "";
        })
        .map(function(dato)
        {
            return '<div class="ficha__dato">' +
                "<dt>" + esc(dato[0]) + "</dt>" +
                "<dd>" + esc(dato[1]) + "</dd>" +
                "</div>";
        })
        .join("");

    const enlace = document.getElementById("det-url");

    if(boton.dataset.url && boton.dataset.url !== "")
    {
        enlace.href = boton.dataset.url;
        enlace.hidden = false;
    }
    else
    {
        enlace.hidden = true;
    }

    abrirModal(modalFicha);
}

document.querySelectorAll(".btn-detalles").forEach(function(boton)
{
    boton.addEventListener("click", function()
    {
        abrirFicha(boton);
    });
});

fichaRating.addEventListener("click", function()
{
    const id = fichaRating.dataset.idjuego;

    cerrarModal(modalFicha);
    abrirResenas(id);
});

/* ---------------- Reseñas ---------------- */

const resTitulo = document.getElementById("res-titulo");
const resTotal = document.getElementById("res-total");
const resPromedio = document.getElementById("res-promedio");
const resBarras = document.getElementById("res-barras");
const resLista = document.getElementById("res-lista");
const resForm = document.getElementById("res-form");
const resIdJuego = document.getElementById("res-idjuego");
const resFormTitulo = document.getElementById("res-form-titulo");
const resSubmit = document.getElementById("res-submit");
const resTituloInput = resForm.querySelector('input[name="titulo"]');
const resComentario = resForm.querySelector('textarea[name="comentario"]');
const resRecomendado = resForm.querySelector('input[name="recomendado"]');

function seleccionarEstrellas(nota)
{
    resForm.querySelectorAll('input[name="calificacion"]').forEach(function(radio)
    {
        radio.checked = (parseInt(radio.value, 10) === nota);
    });
}

function itemResena(resena, indice, idJuego)
{
    const inicial = (resena.usuario || resena.nombre || "?").trim().charAt(0).toUpperCase();

    const insignia = resena.recomendado
        ? '<span class="res-badge res-badge--si">Lo recomienda</span>'
        : '<span class="res-badge res-badge--no">No lo recomienda</span>';

    const borrar = resena.propia
        ? '<form action="resena.php" method="POST" class="res-mine" ' +
          'onsubmit="return confirm(\'¿Eliminar tu reseña?\');">' +
          '<input type="hidden" name="accion" value="eliminar">' +
          '<input type="hidden" name="idJuego" value="' + idJuego + '">' +
          '<button type="submit" class="link-danger">Eliminar mi reseña</button>' +
          "</form>"
        : "";

    return '<article class="res-item' + (resena.propia ? " res-item--propia" : "") + '"' +
        ' style="animation-delay:' + (indice * 40) + 'ms">' +
        '<div class="res-item__top">' +
        '<span class="res-avatar" aria-hidden="true">' + esc(inicial) + "</span>" +
        '<span class="res-meta">' +
        "<b>" + esc(resena.usuario) + "</b>" +
        "<small>" + esc(resena.fecha) + "</small>" +
        "</span>" +
        estrellas(resena.calificacion) +
        "</div>" +
        "<h3>" + esc(resena.titulo) + "</h3>" +
        "<p>" + esc(resena.comentario) + "</p>" +
        insignia +
        borrar +
        "</article>";
}

function abrirResenas(idJuego)
{
    const id = String(idJuego);
    const lista = RESENAS[id] || [];
    const tarjeta = fichaJuego(id);
    const nombre = tarjeta ? tarjeta.dataset.nombre : "el juego";

    const total = lista.length;
    const suma = lista.reduce(function(acumulado, resena)
    {
        return acumulado + resena.calificacion;
    }, 0);

    resTitulo.textContent = "Reseñas de " + nombre;
    resTotal.textContent = total === 0
        ? "Sin reseñas todavía"
        : (total === 1 ? "1 reseña" : total + " reseñas");

    resPromedio.textContent = total === 0
        ? "—"
        : (suma / total).toFixed(1).replace(".", ",");

    let barras = "";

    for(let nota = 5; nota >= 1; nota--)
    {
        const cantidad = lista.filter(function(resena)
        {
            return resena.calificacion === nota;
        }).length;

        const porcentaje = total === 0 ? 0 : (cantidad / total) * 100;

        barras +=
            '<div class="res-bar">' +
            "<span>" + nota + " ★</span>" +
            '<span class="res-bar__track">' +
            '<span class="res-bar__fill" style="width:' + porcentaje + '%"></span>' +
            "</span>" +
            "<span>" + cantidad + "</span>" +
            "</div>";
    }

    resBarras.innerHTML = barras;

    if(total === 0)
    {
        resLista.innerHTML =
            '<p class="res-empty">Este juego todavía no tiene reseñas. ' +
            "Escribe la primera y ayuda a los demás a decidir.</p>";
    }
    else
    {
        resLista.innerHTML = lista.map(function(resena, indice)
        {
            return itemResena(resena, indice, id);
        }).join("");
    }

    resIdJuego.value = id;

    const propia = lista.find(function(resena)
    {
        return resena.propia;
    });

    if(propia)
    {
        resFormTitulo.textContent = "Tu reseña";
        resSubmit.textContent = "Guardar cambios";
        resTituloInput.value = propia.titulo;
        resComentario.value = propia.comentario;
        resRecomendado.checked = propia.recomendado;
        seleccionarEstrellas(propia.calificacion);
    }
    else
    {
        resForm.reset();
        resIdJuego.value = id;
        resFormTitulo.textContent = "Escribe tu reseña";
        resSubmit.textContent = "Publicar reseña";
        resRecomendado.checked = true;
        seleccionarEstrellas(0);
    }

    abrirModal(modalResenas);
}

document.querySelectorAll(".card__rating").forEach(function(boton)
{
    boton.addEventListener("click", function()
    {
        abrirResenas(boton.dataset.idjuego);
    });
});

/* ---------------- Cerrar modales ---------------- */

document.querySelectorAll(".modal").forEach(function(modal)
{
    modal.addEventListener("click", function(evento)
    {
        if(evento.target === modal)
        {
            cerrarModal(modal);
        }
    });
});

document.querySelectorAll("[data-cerrar]").forEach(function(boton)
{
    boton.addEventListener("click", function()
    {
        const modal = document.getElementById(boton.dataset.cerrar);

        if(modal)
        {
            cerrarModal(modal);
        }
    });
});

document.addEventListener("keydown", function(evento)
{
    if(evento.key !== "Escape")
    {
        return;
    }

    document.querySelectorAll(".modal.is-open").forEach(function(modal)
    {
        cerrarModal(modal);
    });
});

/* Al volver de guardar una reseña, reabrir el panel de ese juego */

(function()
{
    const parametros = new URLSearchParams(window.location.search);
    const ver = parametros.get("ver");

    if(ver)
    {
        abrirResenas(ver);
    }
})();

/* ---------------- Filtros ---------------- */

function filtrarJuegos()
{
    const plataforma = document.getElementById("sel-cat").value.toLowerCase();
    const categoria = document.getElementById("sel-sub").value.toLowerCase();
    const textoBusqueda = document.getElementById("txtBuscar").value.toLowerCase();

    document.querySelectorAll(".elemento-juego").forEach(function(juego)
    {
        const nombreJuego = juego.querySelector("h2").textContent.toLowerCase();
        const categoriaJuego = (juego.dataset.categoria || "").toLowerCase();
        const plataformasJuego = (juego.dataset.plataforma || "").toLowerCase();

        const coincideCategoria = categoria === "todos" || categoriaJuego === categoria;
        const coincidePlataforma = plataforma === "todos" || plataformasJuego.includes(plataforma);
        const coincideBusqueda = nombreJuego.includes(textoBusqueda);

        juego.style.display =
            (coincideCategoria && coincidePlataforma && coincideBusqueda)
                ? ""
                : "none";
    });
}

document.getElementById("sel-sub").addEventListener("change", filtrarJuegos);
document.getElementById("sel-cat").addEventListener("change", filtrarJuegos);
document.getElementById("txtBuscar").addEventListener("keyup", filtrarJuegos);

</script>

</body>
</html>
