<?php
/* Panel "Últimos anuncios visitados": visible para todos y en todas las páginas (se incluye desde inc/pie.php). */
$ultimos = ultimos_anuncios();
?>
    <aside id="ultimos" aria-labelledby="titulo-ultimos">
        <h2 id="titulo-ultimos">Últimos anuncios visitados</h2>
<?php if (!$ultimos): ?>
        <p>Todavía no has visitado ningún anuncio.</p>
<?php else: ?>
        <ul>
<?php foreach ($ultimos as $id => $a): ?>
            <li>
                <a href="<?= e(enlace('detalle_anuncio.php', array('id' => $id))) ?>">
                    <img src="<?= e($a['foto']) ?>" alt="<?= e($a['foto_alt']) ?>" width="200" height="120">
                    <strong><?= e($a['titulo']) ?></strong>
                    <span><?= e($a['ciudad']) ?>, <?= e($a['pais']) ?></span>
                    <span><?= e($a['precio']) ?></span>
                </a>
            </li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
    </aside>
