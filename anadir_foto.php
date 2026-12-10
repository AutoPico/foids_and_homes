<?php
require_once 'inc/funciones.php';
require_once 'inc/db.php';

$usuarioActual = usuario_obligatorio();

$anuncios = [];
$fijo = null;
$idFijo = null;
$errorBD = null;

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
        <p>Rellena los datos de la foto. Todos los campos son obligatorios.</p>
<?php if ($errorBD !== null): ?>
        <p class="mensaje-error" role="alert"><?= e($errorBD) ?></p>
<?php endif; ?>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <p class="aviso-info" role="status">Formulario recibido. La subida de la foto se implementará en una próxima práctica.</p>
<?php endif; ?>
        <form action="<?= e(enlace('anadir_foto.php', $idFijo !== null ? array('id' => $idFijo) : array())) ?>" method="post" enctype="multipart/form-data" novalidate>
          <div>
            <label for="foto">Foto *</label>
            <input type="file" name="foto" id="foto" accept="image/*" />
          </div>
          <div>
            <label for="alt">Texto alternativo *</label>
            <input type="text" name="alt" id="alt" aria-describedby="ayuda-alt" />
            <small id="ayuda-alt" class="ayuda">Describe la foto (mínimo 10 caracteres).</small>
          </div>
          <div>
            <label for="titulo">Título *</label>
            <input type="text" name="titulo" id="titulo" />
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