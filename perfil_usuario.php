<?php
require_once 'inc/funciones.php';
usuario_opcional(); // página pública (se llega desde el detalle del anuncio)

// Validar el ID del usuario recibido por GET
$idUsuario = id_valido(get('id'));
if ($idUsuario === null) {
    redirigir('404.php');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$usuario = null;
$anunciosUsuario = [];
$errorBD = null;

try {
    $mysqli = conectar_bd();

    //Consulta preparada
    $stmtUsuario = $mysqli->prepare(
        "SELECT IdUsuario, NomUsuario, Foto, FRegistro
         FROM Usuarios
         WHERE IdUsuario = ?"
    );
    $stmtUsuario->bind_param('i', $idUsuario);
    $stmtUsuario->execute();
    $resUsuario = $stmtUsuario->get_result();
    $usuario = $resUsuario->fetch_assoc();
    $resUsuario->close();
    $stmtUsuario->close();

    if (!$usuario) {
        $mysqli->close();
        redirigir('404.php');
    }

    // Construcción de la consulta
    $stmtAnuncios = $mysqli->prepare(
        "SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio,
                a.Ciudad, a.FRegistro, p.NomPais
         FROM Anuncios a
         INNER JOIN Paises p ON a.Pais = p.IdPais
         WHERE a.Usuario = ?
         ORDER BY a.FRegistro DESC"
    );
    $stmtAnuncios->bind_param('i', $idUsuario);
    $stmtAnuncios->execute();
    $resAnuncios = $stmtAnuncios->get_result();
    while ($fila = $resAnuncios->fetch_assoc()) {
        $anunciosUsuario[] = $fila;
    }
    $resAnuncios->close();
    $stmtAnuncios->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error en perfil_usuario.php: ' . $e->getMessage());
    $errorBD = 'No se ha podido cargar el perfil del usuario en este momento.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}

$title = 'Perfil de usuario';
$css = array('perfil_usuario');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
<?php if ($errorBD !== null): ?>
        <p class="error"><?= htmlspecialchars($errorBD, ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>
        <section class="perfil-usuario">
            <h1><?= htmlspecialchars($usuario['NomUsuario'], ENT_QUOTES, 'UTF-8') ?></h1>
            <img src="<?= htmlspecialchars($usuario['Foto'] ?: 'img/pfp.jpg', ENT_QUOTES, 'UTF-8') ?>"
                 alt="Foto de perfil de <?= htmlspecialchars($usuario['NomUsuario'], ENT_QUOTES, 'UTF-8') ?>" />
            <p>Fecha de incorporación: <?= htmlspecialchars($usuario['FRegistro'], ENT_QUOTES, 'UTF-8') ?></p>
        </section>

        <section class="anuncios-usuario">
            <h2>Anuncios publicados (<?= count($anunciosUsuario) ?>)</h2>
    <?php if (empty($anunciosUsuario)): ?>
            <p>Este usuario aún no tiene anuncios publicados.</p>
    <?php else: ?>
            <div class="listado-simplificado">
        <?php foreach ($anunciosUsuario as $anuncio): ?>
                <article class="anuncio-resumen">
                    <a href="<?= e(enlace('detalle_anuncio.php', array('id' => $anuncio['IdAnuncio']))) ?>">
                        <img src="<?= htmlspecialchars($anuncio['FPrincipal'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($anuncio['Alternativo'], ENT_QUOTES, 'UTF-8') ?>" />
                        <h3><?= htmlspecialchars($anuncio['Titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($anuncio['Ciudad'], ENT_QUOTES, 'UTF-8') ?>,
                           <?= htmlspecialchars($anuncio['NomPais'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><?= htmlspecialchars((string)$anuncio['Precio'], ENT_QUOTES, 'UTF-8') ?> €</p>
                        <p><?= htmlspecialchars($anuncio['FRegistro'], ENT_QUOTES, 'UTF-8') ?></p>
                    </a>
                </article>
        <?php endforeach; ?>
            </div>
    <?php endif; ?>
        </section>
<?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>