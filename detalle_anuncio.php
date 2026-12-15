<?php
require_once 'inc/funciones.php';
usuario_opcional(); // página pública
$idAnuncio = id_valido(get('id'));
if ($idAnuncio === null) {
    redirigir('404.php');
}

registrar_visita_anuncio($idAnuncio); 

$title = 'Detalle del anuncio';
$css = array('detalle_anuncio');
$js = array('galeria_anuncio');
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <article>
<?php require 'inc/ficha_anuncio.php'; ?>
            <form action="mensaje.php" method="get">
                <input type="hidden" name="id" value="<?= e($idAnuncio) ?>">
                <button type="submit">Contactar al anunciante</button>
            </form>
        </article>
    </main>
<?php require_once 'inc/pie.php'; ?>