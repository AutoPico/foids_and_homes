<?php if (empty($ultimosAnuncios)): ?>
    <p>No hay anuncios disponibles en este momento.</p>
<?php else: ?>
    <div class="articulos">
    <?php foreach ($ultimosAnuncios as $anuncio): ?>
        <a href="<?= e(enlace('detalle_anuncio.php', array('id' => $anuncio['IdAnuncio']))) ?>">
            <article>
                <img src="<?= htmlspecialchars($anuncio['FPrincipal'], ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($anuncio['Alternativo'], ENT_QUOTES, 'UTF-8') ?>" />
                <h3><?= htmlspecialchars($anuncio['Titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
                <div class="bloque_info">
                    <p><?= htmlspecialchars($anuncio['Ciudad'], ENT_QUOTES, 'UTF-8') ?>,
                       <?= htmlspecialchars($anuncio['NomPais'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="precio"><?= htmlspecialchars((string)$anuncio['Precio'], ENT_QUOTES, 'UTF-8') ?> €</p>
                </div>
                <p><?= htmlspecialchars($anuncio['FRegistro'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
        </a>
    <?php endforeach; ?>
    </div>
<?php endif; ?>