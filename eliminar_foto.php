<?php
require_once 'inc/funciones.php';

$usuarioActual = usuario_obligatorio();
$id = id_valido(get('id'));
if ($id === null) {
    redirigir('404.php');
}

$conexion = null;
$foto = null;
$error = null;
try {
    $conexion = conectar_bd();
    $stmt = $conexion->prepare(
        'SELECT f.IdFoto, f.Titulo, f.Alternativo, f.Foto, f.Anuncio, a.FPrincipal
         FROM Fotos f INNER JOIN Anuncios a ON f.Anuncio = a.IdAnuncio
         INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario
         WHERE f.IdFoto = ? AND u.NomUsuario = ?'
    );
    $stmt->bind_param('is', $id, $usuarioActual);
    $stmt->execute();
    $foto = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$foto) {
        $conexion->close();
        redirigir('404.php');
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('confirmar') === '1') {
        $stmt = $conexion->prepare('DELETE FROM Fotos WHERE IdFoto = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        if ($foto['Foto'] === $foto['FPrincipal']) {
            $stmt = $conexion->prepare('SELECT Foto, Alternativo FROM Fotos WHERE Anuncio = ? ORDER BY IdFoto ASC LIMIT 1');
            $stmt->bind_param('i', $foto['Anuncio']);
            $stmt->execute();
            $siguiente = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            $rutaPrincipal = $siguiente ? $siguiente['Foto'] : 'img/imagen1.jpg';
            $altPrincipal = $siguiente ? $siguiente['Alternativo'] : 'Imagen de anuncio';
            $stmt = $conexion->prepare('UPDATE Anuncios SET FPrincipal = ?, Alternativo = ? WHERE IdAnuncio = ?');
            $stmt->bind_param('ssi', $rutaPrincipal, $altPrincipal, $foto['Anuncio']);
            $stmt->execute();
            $stmt->close();
        }
        $conexion->close();
        borrar_archivo_seguro($foto['Foto']);
        flash_set('aviso', 'La foto se ha eliminado.');
        redirigir('ver_foto.php', array('id' => (int) $foto['Anuncio']));
    }
} catch (mysqli_sql_exception $e) {
    error_log('Error al eliminar foto: ' . $e->getMessage());
    $error = 'No se ha podido eliminar la foto.';
} finally {
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }
}

$title = 'Confirmar eliminación';
$css = array('respuesta_mensaje', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <h1>Eliminar foto</h1>
      <p>¿Seguro que deseas eliminar la foto <strong><?= e($foto['Titulo']) ?></strong>?</p>
      <p>Texto alternativo: <?= e($foto['Alternativo']) ?></p>
<?php if ($error !== null): ?>
      <p class="mensaje-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
      <form action="<?= e(enlace('eliminar_foto.php', array('id' => $id))) ?>" method="post">
        <input type="hidden" name="confirmar" value="1" />
        <button type="submit">Eliminar definitivamente</button>
      </form>
      <p><a class="boton" href="<?= e(enlace('ver_foto.php', array('id' => (int) $foto['Anuncio']))) ?>">Cancelar</a></p>
    </main>
<?php require_once 'inc/pie.php'; ?>
