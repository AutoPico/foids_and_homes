<?php
require_once 'inc/funciones.php';

$usuarioActual = usuario_obligatorio();
$idAnuncio = id_valido(get('id'));
if ($idAnuncio === null || !anuncio_es_del_usuario($idAnuncio, $usuarioActual)) {
    redirigir('404.php'); // se decide antes de imprimir nada, para que la redirección funcione
}

$enlaceFotos = 'ver_foto.php'; // la ficha enlaza a la versión privada de "Ver fotos"

$title = 'Ver anuncio';
$css = array('detalle_anuncio');
$js = array('galeria_anuncio');
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <article>
<?php require 'inc/ficha_anuncio.php'; ?>
            <form action="anadir_foto.php" method="get">
                <input type="hidden" name="id" value="<?= e($idAnuncio) ?>">
                <button type="submit">Añadir foto a este anuncio</button>
            </form>
            <form action="mensajes_anuncio.php" method="get">
                <input type="hidden" name="id" value="<?= e($idAnuncio) ?>">
                <button type="submit">Ver mensajes recibidos</button>
            </form>
            <form action="modificar_anuncio.php" method="get">
                <input type="hidden" name="id" value="<?= e($idAnuncio) ?>">
                <button type="submit">Modificar anuncio</button>
            </form>
            <form action="eliminar_anuncio.php" method="get">
                <input type="hidden" name="id" value="<?= e($idAnuncio) ?>">
                <button type="submit">Eliminar anuncio</button>
            </form>
        </article>
    </main>
<?php require_once 'inc/pie.php'; ?>
