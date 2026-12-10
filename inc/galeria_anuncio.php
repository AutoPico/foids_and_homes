<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$anuncioGaleria = null;
$fotosAnuncio = [];
$errorGaleria = null;

try {
    $mysqliGal = conectar_bd();

    // Consulta de información del anuncio
    $stmtAnuncio = $mysqliGal->prepare(
        "SELECT a.IdAnuncio, a.Titulo, a.Ciudad, a.Precio, a.FRegistro,
                p.NomPais, ta.NomTAnuncio, tv.NomTVivienda
         FROM Anuncios a
         INNER JOIN Paises p ON a.Pais = p.IdPais
         INNER JOIN TiposAnuncios ta ON a.TAnuncio = ta.IdTAnuncio
         INNER JOIN TiposViviendas tv ON a.TVivienda = tv.IdTVivienda
         WHERE a.IdAnuncio = ?"
    );
    $stmtAnuncio->bind_param('i', $idAnuncio);
    $stmtAnuncio->execute();
    $resAnuncio = $stmtAnuncio->get_result();
    $anuncioGaleria = $resAnuncio->fetch_assoc();
    $resAnuncio->close();
    $stmtAnuncio->close();

    if (!$anuncioGaleria) {
        $mysqliGal->close();
        redirigir('404.php');
    }

    // Fotos asociadas al anuncio
    $stmtFotos = $mysqliGal->prepare(
        "SELECT IdFoto, Titulo, Foto, Alternativo
         FROM Fotos
         WHERE Anuncio = ?
         ORDER BY IdFoto ASC"
    );
    $stmtFotos->bind_param('i', $idAnuncio);
    $stmtFotos->execute();
    $resFotos = $stmtFotos->get_result();
    while ($filaFoto = $resFotos->fetch_assoc()) {
        $fotosAnuncio[] = $filaFoto;
    }
    $resFotos->close();
    $stmtFotos->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error en inc/galeria_anuncio.php: ' . $e->getMessage());
    $errorGaleria = 'No se han podido cargar las fotos del anuncio.';
} finally {
    if (isset($mysqliGal) && $mysqliGal instanceof mysqli) {
        $mysqliGal->close();
    }
}
?>

<?php if ($errorGaleria !== null): ?>
    <p class="error"><?= htmlspecialchars($errorGaleria, ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>
    <section class="info-basica-anuncio">
        <h1><?= htmlspecialchars($anuncioGaleria['Titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p><strong>Tipo:</strong> <?= htmlspecialchars($anuncioGaleria['NomTVivienda'], ENT_QUOTES, 'UTF-8') ?>
           en <?= htmlspecialchars($anuncioGaleria['NomTAnuncio'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Ubicación:</strong> <?= htmlspecialchars($anuncioGaleria['Ciudad'], ENT_QUOTES, 'UTF-8') ?>,
           <?= htmlspecialchars($anuncioGaleria['NomPais'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Precio:</strong> <?= htmlspecialchars((string)$anuncioGaleria['Precio'], ENT_QUOTES, 'UTF-8') ?> €</p>
        <p><strong>Total de fotos:</strong> <?= count($fotosAnuncio) ?></p>
    </section>

    <section class="galeria-fotos">
        <h2>Galería de imágenes</h2>
    <?php if (empty($fotosAnuncio)): ?>
        <p>Este anuncio no tiene fotografías adicionales registradas.</p>
    <?php else: ?>
        <div class="grid-fotos">
        <?php foreach ($fotosAnuncio as $foto): ?>
            <figure class="foto-item">
                <img src="<?= e(imagen_web($foto['Foto'])) ?>"
                     alt="<?= htmlspecialchars($foto['Alternativo'], ENT_QUOTES, 'UTF-8') ?>" />
                <figcaption><?= htmlspecialchars($foto['Titulo'], ENT_QUOTES, 'UTF-8') ?></figcaption>
<?php if (isset($usuarioActual)): ?>
                <form action="eliminar_foto.php" method="get">
                    <input type="hidden" name="id" value="<?= e((string) $foto['IdFoto']) ?>" />
                    <button type="submit">Eliminar foto</button>
                </form>
<?php endif; ?>
            </figure>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
    </section>
<?php endif; ?>