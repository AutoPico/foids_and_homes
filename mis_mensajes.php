<?php
require_once 'inc/funciones.php';
require_once 'inc/db.php';

$usuarioActual = usuario_obligatorio();

$recibidos = [];
$enviados = [];
$errorBD = null;

try {
    $stmtRec = $mysqli->prepare(
        "SELECT m.IdMensaje, m.Texto, m.FRegistro,
                tm.NomTMensaje,
                a.Titulo AS TituloAnuncio,
                u_orig.NomUsuario AS OrigenUsuario
         FROM Mensajes m
         INNER JOIN TiposMensajes tm ON m.TMensaje = tm.IdTMensaje
         INNER JOIN Anuncios a ON m.Anuncio = a.IdAnuncio
         INNER JOIN Usuarios u_orig ON m.UsuOrigen = u_orig.IdUsuario
         INNER JOIN Usuarios u_dest ON m.UsuDestino = u_dest.IdUsuario
         WHERE u_dest.NomUsuario = ?
         ORDER BY m.FRegistro DESC"
    );
    $stmtRec->bind_param('s', $usuarioActual);
    $stmtRec->execute();
    $resRec = $stmtRec->get_result();
    while ($fila = $resRec->fetch_assoc()) {
        $recibidos[] = $fila;
    }
    $resRec->close();
    $stmtRec->close();

    $stmtEnv = $mysqli->prepare(
        "SELECT m.IdMensaje, m.Texto, m.FRegistro,
                tm.NomTMensaje,
                a.Titulo AS TituloAnuncio,
                u_dest.NomUsuario AS DestinoUsuario
         FROM Mensajes m
         INNER JOIN TiposMensajes tm ON m.TMensaje = tm.IdTMensaje
         INNER JOIN Anuncios a ON m.Anuncio = a.IdAnuncio
         INNER JOIN Usuarios u_orig ON m.UsuOrigen = u_orig.IdUsuario
         INNER JOIN Usuarios u_dest ON m.UsuDestino = u_dest.IdUsuario
         WHERE u_orig.NomUsuario = ?
         ORDER BY m.FRegistro DESC"
    );
    $stmtEnv->bind_param('s', $usuarioActual);
    $stmtEnv->execute();
    $resEnv = $stmtEnv->get_result();
    while ($fila = $resEnv->fetch_assoc()) {
        $enviados[] = $fila;
    }
    $resEnv->close();
    $stmtEnv->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar mis_mensajes.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar tus mensajes en este momento.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}

$title = 'Mis Mensajes';
$css = array('mis_mensajes');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
<main id="contenido">
        <h1>Mis Mensajes</h1>

        <p><a class="boton" href="<?= e(enlace('index_log.php')) ?>"><span aria-hidden="true">⬅</span> Volver a mi panel</a></p>

<?php if ($errorBD !== null): ?>
        <p class="error"><?= e($errorBD) ?></p>
<?php else: ?>
        <section>
            <h2>Bandeja de Entrada (Recibidos) — Total: <?= e((string) count($recibidos)) ?></h2>
<?php if (empty($recibidos)): ?>
            <p>No has recibido ningún mensaje.</p>
<?php else: ?>
    <?php foreach ($recibidos as $msg): ?>
            <article>
                <h3>Tipo: <?= e($msg['NomTMensaje']) ?></h3>
                <p><strong>Anuncio:</strong> <?= e($msg['TituloAnuncio']) ?></p>
                <p><strong>De:</strong> <?= e($msg['OrigenUsuario']) ?></p>
                <p><strong>Fecha:</strong> <?= e($msg['FRegistro']) ?></p>
                <p><strong>Mensaje:</strong> <?= e($msg['Texto']) ?></p>
            </article>
    <?php endforeach; ?>
<?php endif; ?>
        </section>

        <section>
            <h2>Mensajes Enviados — Total: <?= e((string) count($enviados)) ?></h2>
<?php if (empty($enviados)): ?>
            <p>No has enviado ningún mensaje.</p>
<?php else: ?>
    <?php foreach ($enviados as $msg): ?>
            <article>
                <h3>Tipo: <?= e($msg['NomTMensaje']) ?></h3>
                <p><strong>Anuncio:</strong> <?= e($msg['TituloAnuncio']) ?></p>
                <p><strong>Para:</strong> <?= e($msg['DestinoUsuario']) ?></p>
                <p><strong>Fecha:</strong> <?= e($msg['FRegistro']) ?></p>
                <p><strong>Mensaje:</strong> <?= e($msg['Texto']) ?></p>
            </article>
    <?php endforeach; ?>
<?php endif; ?>
        </section>
<?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>