<?php
require_once 'inc/funciones.php';

$usuarioActual = usuario_obligatorio();
$error = null;
$resumen = array();
$conexion = null;

try {
    $conexion = conectar_bd();
    $stmt = $conexion->prepare('SELECT IdUsuario, Clave, Foto FROM Usuarios WHERE NomUsuario = ?');
    $stmt->bind_param('s', $usuarioActual);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$usuario) {
        $conexion->close();
        redirigir('404.php');
    }
    $idUsuario = (int) $usuario['IdUsuario'];

    $stmt = $conexion->prepare(
        'SELECT a.IdAnuncio, a.Titulo, COUNT(f.IdFoto) AS Fotos
         FROM Anuncios a LEFT JOIN Fotos f ON f.Anuncio = a.IdAnuncio
         WHERE a.Usuario = ? GROUP BY a.IdAnuncio ORDER BY a.IdAnuncio'
    );
    $stmt->bind_param('i', $idUsuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    while ($fila = $resultado->fetch_assoc()) $resumen[] = $fila;
    $resultado->close();
    $stmt->close();

    $totalFotos = 0;
    foreach ($resumen as $anuncio) $totalFotos += (int) $anuncio['Fotos'];

    $rutasFotos = array();
    $stmt = $conexion->prepare(
        'SELECT a.FPrincipal FROM Anuncios a WHERE a.Usuario = ?'
    );
    $stmt->bind_param('i', $idUsuario);
    $stmt->execute();
    $resultadoPrincipales = $stmt->get_result();
    while ($filaPrincipal = $resultadoPrincipales->fetch_assoc()) {
        $rutasFotos[] = $filaPrincipal['FPrincipal'];
    }
    $resultadoPrincipales->close();
    $stmt->close();

    $stmt = $conexion->prepare(
        'SELECT f.Foto FROM Fotos f INNER JOIN Anuncios a ON f.Anuncio = a.IdAnuncio WHERE a.Usuario = ?'
    );
    $stmt->bind_param('i', $idUsuario);
    $stmt->execute();
    $resultadoGaleria = $stmt->get_result();
    while ($filaGaleria = $resultadoGaleria->fetch_assoc()) {
        $rutasFotos[] = $filaGaleria['Foto'];
    }
    $resultadoGaleria->close();
    $stmt->close();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verificar_clave_usuario(post('clave_actual'), $usuario['Clave'])) {
            $error = 'La contraseña actual no es correcta.';
        } else {
            $conexion->begin_transaction();
            $stmt = $conexion->prepare('DELETE FROM Mensajes WHERE UsuOrigen = ? OR UsuDestino = ?');
            $stmt->bind_param('ii', $idUsuario, $idUsuario);
            $stmt->execute();
            $stmt->close();
            $stmt = $conexion->prepare(
                'DELETE FROM Solicitudes WHERE Anuncio IN (SELECT IdAnuncio FROM Anuncios WHERE Usuario = ?)'
            );
            $stmt->bind_param('i', $idUsuario);
            $stmt->execute();
            $stmt->close();
            $stmt = $conexion->prepare(
                'DELETE FROM Fotos WHERE Anuncio IN (SELECT IdAnuncio FROM Anuncios WHERE Usuario = ?)'
            );
            $stmt->bind_param('i', $idUsuario);
            $stmt->execute();
            $stmt->close();
            $stmt = $conexion->prepare('DELETE FROM Anuncios WHERE Usuario = ?');
            $stmt->bind_param('i', $idUsuario);
            $stmt->execute();
            $stmt->close();
            $stmt = $conexion->prepare('DELETE FROM Usuarios WHERE IdUsuario = ?');
            $stmt->bind_param('i', $idUsuario);
            $stmt->execute();
            $stmt->close();
            $conexion->commit();
            foreach ($rutasFotos as $rutaFoto) {
                borrar_archivo_seguro($rutaFoto);
            }
            if (isset($usuario['Foto']) && strpos((string) $usuario['Foto'], 'img/perfiles/') === 0) {
                borrar_archivo_seguro($usuario['Foto']);
            }
            cerrar_sesion();
            $conexion->close();
            flash_set('aviso', 'Tu cuenta se ha dado de baja.');
            redirigir('index.php');
        }
    }
} catch (mysqli_sql_exception $e) {
    if ($conexion instanceof mysqli) {
        $conexion->rollback();
    }
    error_log('Error al dar de baja: ' . $e->getMessage());
    $error = 'No se ha podido completar la baja.';
} finally {
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }
}

$title = 'Confirmar baja';
$css = array('respuesta_mensaje', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <h1>Darse de baja</h1>
      <p>Tienes <strong><?= e((string) count($resumen)) ?></strong> anuncios y <strong><?= e((string) $totalFotos) ?></strong> fotos.</p>
      <ul>
<?php foreach ($resumen as $anuncio): ?>
        <li><?= e($anuncio['Titulo']) ?>: <?= e((string) $anuncio['Fotos']) ?> fotos</li>
<?php endforeach; ?>
      </ul>
<?php if ($error !== null): ?>
      <p class="mensaje-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
      <form action="darse_baja.php" method="post">
        <label for="clave_actual">Contraseña actual *</label>
        <input type="password" name="clave_actual" id="clave_actual" autocomplete="current-password" />
        <button type="submit">Confirmar baja</button>
      </form>
      <p><a class="boton" href="index_log.php">Cancelar</a></p>
    </main>
<?php require_once 'inc/pie.php'; ?>
