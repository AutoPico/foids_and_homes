<?php
require_once 'inc/funciones.php';
usuario_opcional();
$title = 'Búsqueda avanzada';
$css = array('busqueda');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';

// Conexión a la BD 'pibd' con mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$paises = [];
$tiposAnuncio = [];
$tiposVivienda = [];
$errorBD = null;

try {
    $mysqli = conectar_bd();

    // ----- CONSULTAS SELECT ----- //
    // Rellena los arrays con los datos de la db
    $resPaises = $mysqli->query("SELECT IdPais, NomPais FROM Paises ORDER BY NomPais ASC");
    while ($fila = $resPaises->fetch_assoc()) {
        $paises[] = $fila;
    }
    $resPaises->close();

    $resTiposAnuncio = $mysqli->query("SELECT IdTAnuncio, NomTAnuncio FROM TiposAnuncios ORDER BY NomTAnuncio ASC");
    while ($fila = $resTiposAnuncio->fetch_assoc()) {
        $tiposAnuncio[] = $fila;
    }
    $resTiposAnuncio->close();

    $resTiposVivienda = $mysqli->query("SELECT IdTVivienda, NomTVivienda FROM TiposViviendas ORDER BY NomTVivienda ASC");
    while ($fila = $resTiposVivienda->fetch_assoc()) {
        $tiposVivienda[] = $fila;
    }
    $resTiposVivienda->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar datos del formulario de búsqueda: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar las opciones de búsqueda en este momento.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}
?>
    <main id="contenido">
      <section class="titulo">
        <h1>Descubre tu hogar perfecto</h1>
        <hr />
      </section>
      <div class="buscar-resultados">
        <section class="buscar">
          <?php if ($errorBD !== null): ?>
            <p class="error"><?= htmlspecialchars($errorBD, ENT_QUOTES, 'UTF-8') ?></p>
          <?php endif; ?>

          <form action="resultados.php" method="get">
            <div>
              <label for="pais">País</label>
              <!-- [CAMBIO 3] Opciones dinámicas desde la tabla Paises -->
              <select name="pais" id="pais">
                <option value="">Cualquiera</option>
                <?php foreach ($paises as $pais): ?>
                  <option value="<?= htmlspecialchars((string)$pais['IdPais'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($pais['NomPais'], ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="ciudad">Ciudad / Población</label>
              <input type="text" name="ciudad" id="ciudad" />
            </div>
            <div>
              <label for="tipo_anuncio">Tipo de anuncio</label>
              <select name="tipo_anuncio" id="tipo_anuncio">
                <option value="">Cualquiera</option>
                <?php foreach ($tiposAnuncio as $tipo): ?>
                  <option value="<?= htmlspecialchars((string)$tipo['IdTAnuncio'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($tipo['NomTAnuncio'], ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="tipo_vivienda">Tipo de vivienda</label>
              <select name="tipo_vivienda" id="tipo_vivienda">
                <option value="">Cualquiera</option>
                <?php foreach ($tiposVivienda as $vivienda): ?>
                  <option value="<?= htmlspecialchars((string)$vivienda['IdTVivienda'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($vivienda['NomTVivienda'], ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <span>Precio</span>
              <div class="precio-group">
                <label for="precio_min">Mínimo
                  <input type="number" name="precio_min" id="precio_min" placeholder="Min." />
                </label>
                <label for="precio_max">Máximo
                  <input type="number" name="precio_max" id="precio_max" placeholder="Max." />
                </label>
              </div>
            </div>
            <div>
              <label for="fecha">Fecha de publicación</label>
              <input type="date" name="fecha" id="fecha" />
            </div>

            <button type="submit">BUSCAR</button>
          </form>
        </section>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>