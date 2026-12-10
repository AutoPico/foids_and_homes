<?php
require_once 'inc/funciones.php';
require_once 'inc/db.php';
require_once 'inc/validacion.php';

$usuarioActual = usuario_obligatorio();

$anuncios = [];
$fijo = null;
$idFijo = null;
$errorBD = null;
$errores = array();
$v = array('titulo' => '', 'alt' => '', 'anuncio' => '');

if (get('id') !== '') {
    $idFijo = id_valido(get('id'));
    if ($idFijo === null) {
        redirigir('404.php');
    }
}

try {
    $stmt = $mysqli->prepare(
        "SELECT a.IdAnuncio, a.Titulo
         FROM Anuncios a
         INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario
         WHERE u.NomUsuario = ?
         ORDER BY a.FRegistro DESC"
    );
    $stmt->bind_param('s', $usuarioActual);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($fila = $res->fetch_assoc()) {
        $idFila = (int) $fila['IdAnuncio'];
        $anuncios[$idFila] = $fila;
        if ($idFijo !== null && $idFila === $idFijo) {
            $fijo = $fila;
        }
    }
    $res->close();
    $stmt->close();

    if ($idFijo !== null && $fijo === null) {
        redirigir('404.php');
    }
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar anuncios en anadir_foto.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar tus anuncios en este momento.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v['titulo'] = trim(post('titulo'));
    $v['alt'] = trim(post('alt'));
    $v['anuncio'] = trim(post('anuncio'));
    $idAnuncio = validar_entero_formulario($v['anuncio'], 1, 2147483647);
    $nombreArchivo = '';
    if (!escrito($v['titulo'])) $errores['titulo'] = 'El título es obligatorio.';
    if (mb_strlen($v['titulo'], 'UTF-8') > 150) $errores['titulo'] = 'El título no puede superar los 150 caracteres.';
    if (!validar_texto_alternativo($v['alt'])) $errores['alt'] = 'El texto alternativo debe tener al menos 10 caracteres y no comenzar por foto, imagen o texto.';
    if ($idAnuncio === null || !anuncio_es_del_usuario($idAnuncio, $usuarioActual)) $errores['anuncio'] = 'Selecciona uno de tus anuncios.';
    if (!isset($_FILES['foto']) || !isset($_FILES['foto']['error']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        $errores['foto'] = 'Selecciona la foto. Antes de enviarla, copia ese archivo manualmente a la carpeta img del servidor.';
    } else {
        $nombreArchivo = basename(str_replace('\\', '/', (string) $_FILES['foto']['name']));
        $rutaEnServidor = __DIR__ . '/img/' . $nombreArchivo;
        if ($nombreArchivo === '' || !is_file($rutaEnServidor) || @getimagesize($rutaEnServidor) === false) {
            $errores['foto'] = 'La foto seleccionada debe ser una imagen ya copiada manualmente en la carpeta img del servidor.';
        }
    }
    if (!$errores) {
        try {
            $conexion = conectar_bd();
            $foto = 'img/' . $nombreArchivo;
            $conexion->begin_transaction();
            $stmtCantidad = $conexion->prepare('SELECT COUNT(*) AS Total FROM Fotos WHERE Anuncio = ?');
            $stmtCantidad->bind_param('i', $idAnuncio);
            $stmtCantidad->execute();
            $cantidad = (int) $stmtCantidad->get_result()->fetch_assoc()['Total'];
            $stmtCantidad->close();
            $stmt = $conexion->prepare('INSERT INTO Fotos (Titulo, Foto, Alternativo, Anuncio) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('sssi', $v['titulo'], $foto, $v['alt'], $idAnuncio);
            $stmt->execute();
            $stmt->close();
            if ($cantidad === 0) {
                $stmt = $conexion->prepare('UPDATE Anuncios SET FPrincipal = ?, Alternativo = ? WHERE IdAnuncio = ?');
                $stmt->bind_param('ssi', $foto, $v['alt'], $idAnuncio);
                $stmt->execute();
                $stmt->close();
            }
            $conexion->commit();
            $conexion->close();
            flash_set('aviso', 'La foto se ha añadido al anuncio.');
            redirigir('ver_anuncio.php', array('id' => $idAnuncio));
        } catch (mysqli_sql_exception $e) {
            if (isset($conexion) && $conexion instanceof mysqli) {
                $conexion->rollback();
            }
            error_log('Error al añadir foto: ' . $e->getMessage());
            $errorBD = 'No se ha podido añadir la foto.';
        }
    }
}

$title = 'Añadir foto a anuncio';
$css = array('registro', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <div class="container">
        <h1>Añadir foto a un anuncio</h1>
        <hr />
        <p>Rellena los datos de la foto. Todos los campos son obligatorios. En esta práctica, copia primero la imagen manualmente a la carpeta <code>img</code> del servidor; no se guarda mediante la subida del formulario.</p>
<?php if ($errorBD !== null): ?>
        <p class="mensaje-error" role="alert"><?= e($errorBD) ?></p>
<?php endif; ?>
<?php foreach ($errores as $error): ?>
        <p class="mensaje-error" role="alert"><?= e($error) ?></p>
<?php endforeach; ?>
        <form action="<?= e(enlace('anadir_foto.php', $idFijo !== null ? array('id' => $idFijo) : array())) ?>" method="post" enctype="multipart/form-data" novalidate>
          <div>
            <label for="foto">Foto *</label>
            <input type="file" name="foto" id="foto" accept="image/*" required />
          </div>
          <div>
            <label for="alt">Texto alternativo *</label>
            <input type="text" name="alt" id="alt" value="<?= e($v['alt']) ?>" aria-describedby="ayuda-alt" />
            <small id="ayuda-alt" class="ayuda">Describe la foto (mínimo 10 caracteres).</small>
          </div>
          <div>
            <label for="titulo">Título *</label>
            <input type="text" name="titulo" id="titulo" maxlength="150" value="<?= e($v['titulo']) ?>" />
          </div>
          <div>
            <label for="anuncio">Anuncio *</label>
<?php if ($fijo !== null): ?>
            <select id="anuncio" disabled>
              <option selected><?= e($fijo['Titulo']) ?></option>
            </select>
            <input type="hidden" name="anuncio" value="<?= e((string) $idFijo) ?>" />
<?php else: ?>
            <select name="anuncio" id="anuncio">
              <option value="" selected>-- Selecciona un anuncio --</option>
<?php foreach ($anuncios as $idAn => $a): ?>
              <option value="<?= e((string) $idAn) ?>"><?= e($a['Titulo']) ?></option>
<?php endforeach; ?>
            </select>
<?php endif; ?>
          </div>
          <button type="submit">Añadir foto</button>
        </form>
        <p><a href="<?= e(enlace('index_log.php')) ?>">Volver a mi panel</a></p>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>