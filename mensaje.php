<?php
require_once 'inc/funciones.php';
require_once 'inc/db.php';

usuario_obligatorio();

$id = id_valido(get('id'));
if ($id === null) {
    redirigir('404.php');
}

$anuncio = null;
$tipos = [];$errorBD = null;

try {
    $stmtAnuncio =$mysqli->prepare(
        "SELECT a.IdAnuncio, a.Titulo, u.NomUsuario
         FROM Anuncios a
         INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario
         WHERE a.IdAnuncio = ?"
    );
    $stmtAnuncio->bind_param('i', $id);$stmtAnuncio->execute();
    $resAnuncio =$stmtAnuncio->get_result();
    $anuncio =$resAnuncio->fetch_assoc();
    $resAnuncio->close();$stmtAnuncio->close();

    if (!$anuncio) {
        redirigir('404.php');
    }

    $stmtTipos =$mysqli->prepare("SELECT IdTMensaje, NomTMensaje FROM TiposMensajes ORDER BY IdTMensaje ASC");
    $stmtTipos->execute();
    $resTipos =$stmtTipos->get_result();
    while ($fila =$resTipos->fetch_assoc()) {
        $tipos[] =$fila;
    }
    $resTipos->close();$stmtTipos->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar mensaje.php: ' . $e->getMessage());$errorBD = 'No se ha podido cargar el formulario de contacto en este momento.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {$mysqli->close();
    }
}

$title = 'Contactar al anunciante';
$css = array('mensaje');$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <h1>Contacto al anunciante</h1>
<?php if ($errorBD !== null): ?>
        <p class="error"><?= e($errorBD) ?></p>
<?php else: ?>
        <p>Anuncio: <strong><?= e($anuncio['Titulo']) ?></strong> (<?= e($anuncio['NomUsuario']) ?>)</p>
        <form action="respuesta_mensaje.php" method="post" novalidate>
            <input type="hidden" name="id" value="<?= e((string) $id) ?>">
            <label for="texto_mensaje">Mensaje:</label>
            <textarea id="texto_mensaje" name="texto_mensaje" rows="10" cols="50" placeholder="Escribe aquí tu consulta..."></textarea>

            <fieldset>
                <legend>Tipo de mensaje</legend>
<?php $primero = true; foreach ($tipos as$tipo): ?>
                <div class="radio-option">
                    <input type="radio" id="tipo_<?= e((string) $tipo['IdTMensaje']) ?>" name="tipo_mensaje" value="<?= e((string) $tipo['IdTMensaje']) ?>"<?= $primero ? ' checked' : '' ?>>
                    <label for="tipo_<?= e((string) $tipo['IdTMensaje']) ?>"><?= e($tipo['NomTMensaje']) ?></label>
                </div>
<?php $primero = false; endforeach; ?>
            </fieldset>
            <button type="submit">Enviar mensaje</button>
        </form>
<?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>