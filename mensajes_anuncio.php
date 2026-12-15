<?php
require_once 'inc/funciones.php';

$usuarioActual = usuario_obligatorio();
$idAnuncio = id_valido(get('id'));
if ($idAnuncio === null || !anuncio_es_del_usuario($idAnuncio, $usuarioActual)) {
    redirigir('404.php');
}

$anuncio = null;
$mensajes = [];
$errorBD = null;
$conexion = null;

try {
    $conexion = conectar_bd();

    // Información básica del anuncio
    $stmt = $conexion->prepare(
        'SELECT a.IdAnuncio, a.Titulo, a.Ciudad, a.Precio, a.FRegistro,
                p.NomPais, ta.NomTAnuncio, tv.NomTVivienda
         FROM Anuncios a
         INNER JOIN Paises p ON a.Pais = p.IdPais
         INNER JOIN TiposAnuncios ta ON a.TAnuncio = ta.IdTAnuncio
         INNER JOIN TiposViviendas tv ON a.TVivienda = tv.IdTVivienda
         WHERE a.IdAnuncio = ?'
    );
    $stmt->bind_param('i', $idAnuncio);
    $stmt->execute();
    $res = $stmt->get_result();
    $anuncio = $res->fetch_assoc();
    $res->close();
    $stmt->close();

    // Mensajes recibidos en el anuncio
    $stmt = $conexion->prepare(
        'SELECT m.IdMensaje, m.Texto, m.FRegistro, tm.NomTMensaje,
                u.IdUsuario AS IdOrigen, u.NomUsuario AS Origen
         FROM Mensajes m
         INNER JOIN Anuncios a ON m.Anuncio = a.IdAnuncio
         INNER JOIN TiposMensajes tm ON m.TMensaje = tm.IdTMensaje
         INNER JOIN Usuarios u ON m.UsuOrigen = u.IdUsuario
         WHERE m.Anuncio = ? AND m.UsuDestino = a.Usuario
         ORDER BY m.FRegistro DESC'
    );
    $stmt->bind_param('i', $idAnuncio);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($fila = $res->fetch_assoc()) {
        $mensajes[] = $fila;
    }
    $res->close();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error en mensajes_anuncio.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar los mensajes del anuncio en este momento.';
} finally {
    if ($conexion instanceof mysqli) {
        $conexion->close();
    }
}

$title = 'Mensajes del anuncio';
$css = array('mis_mensajes');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <h1>Mensajes recibidos en el anuncio</h1>
        <p><a class="boton" href="<?= e(enlace('ver_anuncio.php', array('id' => $idAnuncio))) ?>"><span aria-hidden="true">⬅</span> Volver a mi anuncio</a></p>
<?php if ($errorBD !== null || $anuncio === null): ?>
        <p class="error"><?= e($errorBD !== null ? $errorBD : 'No se ha encontrado el anuncio.') ?></p>
<?php else: ?>
        <section>
            <h2><?= e($anuncio['Titulo']) ?></h2>
            <p><strong>Tipo:</strong> <?= e($anuncio['NomTVivienda']) ?> en <?= e($anuncio['NomTAnuncio']) ?></p>
            <p><strong>Ubicación:</strong> <?= e($anuncio['Ciudad']) ?>, <?= e($anuncio['NomPais']) ?></p>
            <p><strong>Precio:</strong> <?= e((string) $anuncio['Precio']) ?> €</p>
            <p><strong>Fecha de publicación:</strong> <?= e($anuncio['FRegistro']) ?></p>
        </section>
        <section>
            <h2>Mensajes recibidos — Total: <?= e(count($mensajes)) ?></h2>
    <?php if (empty($mensajes)): ?>
            <p>Este anuncio todavía no ha recibido ningún mensaje.</p>
    <?php else: ?>
        <?php foreach ($mensajes as $msg): ?>
            <article>
                <h3>Tipo: <?= e($msg['NomTMensaje']) ?></h3>
                <p><strong>De:</strong> <a href="<?= e(enlace('perfil_usuario.php', array('id' => $msg['IdOrigen']))) ?>"><?= e($msg['Origen']) ?></a></p>
                <p><strong>Fecha:</strong> <?= e($msg['FRegistro']) ?></p>
                <p><strong>Mensaje:</strong> <?= e($msg['Texto']) ?></p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
        </section>
<?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>
