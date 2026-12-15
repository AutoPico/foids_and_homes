<?php
require_once 'inc/funciones.php';
$usuarioActual = usuario_obligatorio();

$idAnuncio = id_valido(get('id'));
if ($idAnuncio === null || !anuncio_es_del_usuario($idAnuncio, $usuarioActual)) {
    redirigir('404.php');
}

$title = 'Fotos de mi anuncio';
$css = array('ver_fotos');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <?php require 'inc/galeria_anuncio.php'; ?>
        <p>
            <a class="boton" href="<?= e(enlace('ver_anuncio.php', array('id' => $idAnuncio))) ?>">
                Volver a mi anuncio
            </a>
        </p>
    </main>
<?php require_once 'inc/pie.php'; ?>
