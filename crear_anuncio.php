<?php
require_once 'inc/funciones.php';
require_once 'inc/db.php';

usuario_obligatorio();

$tiposAnuncio = [];
$tiposVivienda = [];
$paises = [];
$errorBD = null;

try {
    $stmtTA = $mysqli->prepare("SELECT IdTAnuncio, NomTAnuncio FROM TiposAnuncios ORDER BY NomTAnuncio ASC");
    $stmtTA->execute();
    $resTA = $stmtTA->get_result();
    while ($fila = $resTA->fetch_assoc()) {
        $tiposAnuncio[] = $fila;
    }
    $resTA->close();
    $stmtTA->close();

    $stmtTV = $mysqli->prepare("SELECT IdTVivienda, NomTVivienda FROM TiposViviendas ORDER BY NomTVivienda ASC");
    $stmtTV->execute();
    $resTV = $stmtTV->get_result();
    while ($fila = $resTV->fetch_assoc()) {
        $tiposVivienda[] = $fila;
    }
    $resTV->close();
    $stmtTV->close();

    $stmtP = $mysqli->prepare("SELECT IdPais, NomPais FROM Paises ORDER BY NomPais ASC");
    $stmtP->execute();
    $resP = $stmtP->get_result();
    while ($fila = $resP->fetch_assoc()) {
        $paises[] = $fila;
    }
    $resP->close();
    $stmtP->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar opciones en crear_anuncio.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar las opciones del formulario en este momento.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}

$title = 'Crear anuncio';
$css = array('registro', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <div class="container">
        <h1>Crear anuncio</h1>
        <hr />
        <p>Rellena los datos del anuncio. Los campos marcados con (*) son obligatorios.</p>
<?php if ($errorBD !== null): ?>
        <p class="mensaje-error" role="alert"><?= e($errorBD) ?></p>
<?php endif; ?>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <p class="aviso-info" role="status">Formulario recibido. El anuncio se guardará en la base de datos en una próxima práctica.</p>
<?php endif; ?>
        <form action="<?= e(enlace('crear_anuncio.php')) ?>" method="post" novalidate>
          <div>
            <label for="tipo_anuncio">Tipo de anuncio *</label>
            <select name="tipo_anuncio" id="tipo_anuncio">
              <option value="">-- Selecciona un tipo --</option>
<?php foreach ($tiposAnuncio as $tipo): ?>
              <option value="<?= e((string) $tipo['IdTAnuncio']) ?>"><?= e($tipo['NomTAnuncio']) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="tipo_vivienda">Tipo de vivienda *</label>
            <select name="tipo_vivienda" id="tipo_vivienda">
              <option value="">-- Selecciona un tipo --</option>
<?php foreach ($tiposVivienda as $vivienda): ?>
              <option value="<?= e((string) $vivienda['IdTVivienda']) ?>"><?= e($vivienda['NomTVivienda']) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="titulo">Título *</label>
            <input type="text" name="titulo" id="titulo" />
          </div>
          <div>
            <label for="texto">Texto *</label>
            <textarea name="texto" id="texto" rows="5"></textarea>
          </div>
          <div>
            <label for="pais">País *</label>
            <select name="pais" id="pais">
              <option value="">-- Selecciona un país --</option>
<?php foreach ($paises as $pais): ?>
              <option value="<?= e((string) $pais['IdPais']) ?>"><?= e($pais['NomPais']) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="ciudad">Ciudad *</label>
            <input type="text" name="ciudad" id="ciudad" />
          </div>
          <div>
            <label for="precio">Precio (€) *</label>
            <input type="text" inputmode="decimal" name="precio" id="precio" />
          </div>
          <div>
            <label for="superficie">Superficie (m²)</label>
            <input type="text" inputmode="numeric" name="superficie" id="superficie" />
          </div>
          <div>
            <label for="habitaciones">Número de habitaciones</label>
            <input type="text" inputmode="numeric" name="habitaciones" id="habitaciones" />
          </div>
          <div>
            <label for="banos">Número de baños</label>
            <input type="text" inputmode="numeric" name="banos" id="banos" />
          </div>
          <div>
            <label for="planta">Planta</label>
            <input type="text" inputmode="numeric" name="planta" id="planta" />
          </div>
          <div>
            <label for="anio">Año de construcción</label>
            <input type="text" inputmode="numeric" name="anio" id="anio" />
          </div>
          <button type="submit">Crear anuncio</button>
        </form>
        <p><a href="<?= e(enlace('index_log.php')) ?>">Volver a mi panel</a></p>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>