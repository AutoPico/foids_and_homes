<?php
require_once 'inc/funciones.php';
require_once 'inc/db.php';

$usuarioActual = usuario_obligatorio();

$anuncios = [];
$errorBD = null;

try {
    $stmt = $mysqli->prepare(
        "SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio,
                a.Ciudad, a.Superficie, a.FRegistro,
                p.NomPais, u.NomUsuario, u.Foto AS FotoUsuario
         FROM Anuncios a
         INNER JOIN Paises p ON a.Pais = p.IdPais
         INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario
         WHERE u.NomUsuario = ?
         ORDER BY a.FRegistro DESC"
    );
    $stmt->bind_param('s', $usuarioActual);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($fila = $res->fetch_assoc()) {
        $anuncios[] = $fila;
    }
    $res->close();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar mis_anuncios.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar tus anuncios en este momento.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}

$title = 'Mis anuncios';
$css = array('resultados');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <section class="resultados" aria-label="Mis anuncios">
            <div class="criterios">
                <h1>Mis anuncios</h1>
                <p>Total de anuncios publicados: <strong><?= e(count($anuncios)) ?></strong></p>
                <p><a class="boton" href="<?= e(enlace('index_log.php')) ?>"><span aria-hidden="true">⬅</span> Volver a mi panel</a></p>
            </div>
<?php if ($errorBD !== null): ?>
            <p class="error"><?= e($errorBD) ?></p>
<?php elseif (empty($anuncios)): ?>
            <p class="vacio">Todavía no tienes ningún anuncio. <a class="boton" href="<?= e(enlace('crear_anuncio.php')) ?>">Crea el primero</a>.</p>
<?php else: ?>
    <?php foreach ($anuncios as $a): ?>
            <a href="<?= e(enlace('ver_anuncio.php', array('id' => $a['IdAnuncio']))) ?>">
                <article class="publicacion">
                    <img src="<?= e(imagen_web($a['FPrincipal'])) ?>" alt="<?= e($a['Alternativo']) ?>" />
                    <h3><?= e($a['Titulo']) ?></h3>
                    <div class="bloque_usuario">
                        <img src="<?= e(imagen_web($a['FotoUsuario'], 'img/pfp.jpg')) ?>" alt="Foto de perfil de <?= e($a['NomUsuario']) ?>" class="pfp" />
                        <h4><?= e($a['NomUsuario']) ?></h4>
                    </div>
                    <p><?= e($a['Ciudad']) ?></p>
                    <p><?= e($a['NomPais']) ?></p>
                    <p><?= e($a['FRegistro']) ?></p>
                    <p><?= e((string)$a['Superficie']) ?> m2</p>
                    <h3><?= e((string)$a['Precio']) ?> €</h3>
                </article>
            </a>
            <p class="acciones"><a class="boton" href="<?= e(enlace('anadir_foto.php', array('id' => $a['IdAnuncio']))) ?>">Añadir foto a este anuncio</a></p>
            <p class="acciones"><a class="boton" href="<?= e(enlace('modificar_anuncio.php', array('id' => $a['IdAnuncio']))) ?>">Modificar anuncio</a></p>
            <p class="acciones"><a class="boton" href="<?= e(enlace('eliminar_anuncio.php', array('id' => $a['IdAnuncio']))) ?>">Eliminar anuncio</a></p>
    <?php endforeach; ?>
<?php endif; ?>
        </section>
    </main>
<?php require_once 'inc/pie.php'; ?>