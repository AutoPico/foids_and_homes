<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$detalleAnuncio = null;
$miniaturasAnuncio = [];
$errorFicha = null;

try {
    $mysqliFicha = conectar_bd();

    // Consulta de los datos completos del anuncio, sus tipos, país y usuario 
    $stmtAnuncio = $mysqliFicha->prepare(
        "SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio,
                a.Texto, a.Ciudad, a.Superficie, a.NHabitaciones, a.NBanyos,
                a.Planta, a.Anyo, a.FRegistro, a.Usuario AS IdUsuario,
                p.NomPais, ta.NomTAnuncio, tv.NomTVivienda,
                u.NomUsuario
         FROM Anuncios a
         INNER JOIN Paises p ON a.Pais = p.IdPais
         INNER JOIN TiposAnuncios ta ON a.TAnuncio = ta.IdTAnuncio
         INNER JOIN TiposViviendas tv ON a.TVivienda = tv.IdTVivienda
         INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario
         WHERE a.IdAnuncio = ?"
    );
    $stmtAnuncio->bind_param('i', $idAnuncio);
    $stmtAnuncio->execute();
    $resAnuncio = $stmtAnuncio->get_result();
    $detalleAnuncio = $resAnuncio->fetch_assoc();
    $resAnuncio->close();
    $stmtAnuncio->close();

    if (!$detalleAnuncio) {
        $mysqliFicha->close();
        redirigir('404.php');
    }

    // Fotos asociadas al anuncio
    $stmtFotos = $mysqliFicha->prepare(
        "SELECT IdFoto, Titulo, Foto, Alternativo
         FROM Fotos
         WHERE Anuncio = ?
         ORDER BY IdFoto ASC"
    );
    $stmtFotos->bind_param('i', $idAnuncio);
    $stmtFotos->execute();
    $resFotos = $stmtFotos->get_result();
    while ($filaFoto = $resFotos->fetch_assoc()) {
        $miniaturasAnuncio[] = $filaFoto;
    }
    $resFotos->close();
    $stmtFotos->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error en inc/ficha_anuncio.php: ' . $e->getMessage());
    $errorFicha = 'No se han podido cargar los detalles del anuncio en este momento.';
} finally {
    if (isset($mysqliFicha) && $mysqliFicha instanceof mysqli) {
        $mysqliFicha->close();
    }
}
?>

<?php if ($errorFicha !== null): ?>
    <p class="error"><?= htmlspecialchars($errorFicha, ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>
    <h1><?= htmlspecialchars($detalleAnuncio['Titulo'], ENT_QUOTES, 'UTF-8') ?></h1>

    <figure class="foto-principal">
        <img src="<?= htmlspecialchars($detalleAnuncio['FPrincipal'], ENT_QUOTES, 'UTF-8') ?>"
             alt="<?= htmlspecialchars($detalleAnuncio['Alternativo'], ENT_QUOTES, 'UTF-8') ?>" />
    </figure>

    <p><strong>Operación:</strong> <?= htmlspecialchars($detalleAnuncio['NomTAnuncio'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Tipo de inmueble:</strong> <?= htmlspecialchars($detalleAnuncio['NomTVivienda'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Precio:</strong> <?= htmlspecialchars((string)$detalleAnuncio['Precio'], ENT_QUOTES, 'UTF-8') ?> €</p>
    <p><strong>Ubicación:</strong> <?= htmlspecialchars($detalleAnuncio['Ciudad'], ENT_QUOTES, 'UTF-8') ?>,
       <?= htmlspecialchars($detalleAnuncio['NomPais'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Fecha de publicación:</strong> <?= htmlspecialchars($detalleAnuncio['FRegistro'], ENT_QUOTES, 'UTF-8') ?></p>

    <section class="descripcion">
        <h2>Descripción</h2>
        <p><?= nl2br(htmlspecialchars($detalleAnuncio['Texto'], ENT_QUOTES, 'UTF-8')) ?></p>
    </section>

    <section class="caracteristicas">
        <h2>Características</h2>
        <ul>
            <li>Superficie: <?= htmlspecialchars((string)$detalleAnuncio['Superficie'], ENT_QUOTES, 'UTF-8') ?> m²</li>
            <li>Habitaciones: <?= htmlspecialchars((string)$detalleAnuncio['NHabitaciones'], ENT_QUOTES, 'UTF-8') ?></li>
            <li>Baños: <?= htmlspecialchars((string)$detalleAnuncio['NBanyos'], ENT_QUOTES, 'UTF-8') ?></li>
            <li>Planta: <?= htmlspecialchars((string)$detalleAnuncio['Planta'], ENT_QUOTES, 'UTF-8') ?></li>
            <li>Año: <?= htmlspecialchars((string)$detalleAnuncio['Anyo'], ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
    </section>

    <section class="miniaturas">
        <h2>Fotos del anuncio</h2>
    <?php if (empty($miniaturasAnuncio)): ?>
        <p>No hay fotos adicionales para este anuncio.</p>
    <?php else: ?>
        <div class="lista-miniaturas">
        <?php foreach ($miniaturasAnuncio as $foto): ?>
            <img src="<?= htmlspecialchars($foto['Foto'], ENT_QUOTES, 'UTF-8') ?>"
                 alt="<?= htmlspecialchars($foto['Alternativo'], ENT_QUOTES, 'UTF-8') ?>"
                 title="<?= htmlspecialchars($foto['Titulo'], ENT_QUOTES, 'UTF-8') ?>" />
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
        <p>
            <a href="<?= e(enlace(isset($enlaceFotos) ? $enlaceFotos : 'ver_fotos.php', array('id' => $idAnuncio))) ?>">Ver todas las fotos</a>
        </p>
    </section>

    <section class="publicado-por">
        <h2>Publicado por</h2>
        <p>
            <a href="<?= e(enlace('perfil_usuario.php', array('id' => $detalleAnuncio['IdUsuario']))) ?>">
                <?= htmlspecialchars($detalleAnuncio['NomUsuario'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        </p>
    </section>
<?php endif; ?>