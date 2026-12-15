<?php
require_once 'inc/funciones.php';
usuario_opcional();
http_response_code(404);
$title = '404 - Página no encontrada';
$css = array('404');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <h1>ERROR 404</h1>
        <h2>Página no encontrada</h2>
        <p>Lo sentimos, la página que buscas no existe.</p>
        <a class="boton" href="<?= e(usuario_actual() !== null ? enlace('index_log.php') : 'index.php') ?>">Volver a la página principal</a>
    </main>
<?php require_once 'inc/pie.php'; ?>
