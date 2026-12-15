<?php
require_once 'inc/funciones.php';
usuario_opcional(); // página pública

$idAnuncio = id_valido(get('id'));
if ($idAnuncio === null) {
    redirigir('404.php');
}

$title = 'Fotos del anuncio';
$css = array('ver_fotos');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <?php require 'inc/galeria_anuncio.php'; ?>
        <p class="acciones-fotos">
            <a class="boton-volver" href="<?= e(enlace('detalle_anuncio.php', array('id' => $idAnuncio))) ?>">
                <span aria-hidden="true">&larr;</span>
                Volver al detalle del anuncio
            </a>
        </p>
    </main>
<?php require_once 'inc/pie.php'; ?>
