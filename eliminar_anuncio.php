<?php
require_once 'inc/funciones.php';

$usuarioActual = usuario_obligatorio();
$id = id_valido(get('id'));
if ($id === null || !anuncio_es_del_usuario($id, $usuarioActual)) {
    redirigir('404.php');
}

$error = null;
$conexion = null;
try {
    $conexion = conectar_bd();
    $stmt = $conexion->prepare(
        'SELECT a.Titulo, a.Ciudad, a.FPrincipal, COUNT(f.IdFoto) AS Fotos
         FROM Anuncios a LEFT JOIN Fotos f ON f.Anuncio = a.IdAnuncio
         WHERE a.IdAnuncio = ? GROUP BY a.IdAnuncio'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $anuncio = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$anuncio) {
        $conexion->close();
        redirigir('404.php');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $actual = buscar_usuario_bd($usuarioActual);
        if (!$actual || !verificar_clave_usuario(post('clave_actual'), $actual['Clave'])) {
            $error = 'La contraseña actual no es correcta.';
        } else {
            $rutasFotos = array();
            $stmtFotos = $conexion->prepare('SELECT Foto FROM Fotos WHERE Anuncio = ?');
            $stmtFotos->bind_param('i', $id);
            $stmtFotos->execute();
            $resultadoFotos = $stmtFotos->get_result();
            while ($filaFoto = $resultadoFotos->fetch_assoc()) {
                $rutasFotos[] = $filaFoto['Foto'];
            }
            $resultadoFotos->close();
            $stmtFotos->close();
            $conexion->begin_transaction();
            $stmt = $conexion->prepare('DELETE FROM Mensajes WHERE Anuncio = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            $stmt = $conexion->prepare('DELETE FROM Solicitudes WHERE Anuncio = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            $stmt = $conexion->prepare('DELETE FROM Fotos WHERE Anuncio = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            $stmt = $conexion->prepare('DELETE FROM Anuncios WHERE IdAnuncio = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            $conexion->commit();
            $conexion->close();
            borrar_archivo_seguro($anuncio['FPrincipal']);
            foreach ($rutasFotos as $rutaFoto) {
                borrar_archivo_seguro($rutaFoto);
            }
            flash_set('aviso', 'El anuncio se ha eliminado.');
            redirigir('mis_anuncios.php');
        }
    }
} catch (mysqli_sql_exception $e) {
    if ($conexion instanceof mysqli) {
        $conexion->rollback();
    }
    error_log('Error al eliminar anuncio: ' . $e->getMessage());
    $error = 'No se ha podido eliminar el anuncio.';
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
      <h1>Eliminar anuncio</h1>
      <p>¿Seguro que deseas eliminar el anuncio <strong><?= e($anuncio['Titulo']) ?></strong> de <?= e($anuncio['Ciudad']) ?>?</p>
      <p>Número de fotos asociado: <strong><?= e((string) $anuncio['Fotos']) ?></strong></p>
<?php if ($error !== null): ?>
      <p class="mensaje-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
      <form action="<?= e(enlace('eliminar_anuncio.php', array('id' => $id))) ?>" method="post">
        <label for="clave_actual">Contraseña actual *</label>
        <input type="password" name="clave_actual" id="clave_actual" autocomplete="current-password" />
        <button type="submit">Eliminar definitivamente</button>
      </form>
      <p><a class="boton" href="<?= e(enlace('ver_anuncio.php', array('id' => $id))) ?>">Cancelar</a></p>
    </main>
<?php require_once 'inc/pie.php'; ?>
