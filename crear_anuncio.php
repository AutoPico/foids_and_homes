<?php
require_once 'inc/funciones.php';
require_once 'inc/db.php';
require_once 'inc/validacion.php';

usuario_obligatorio();

$tiposAnuncio = [];
$tiposVivienda = [];
$paises = [];
$errorBD = null;
$errores = array();
$v = array(
    'tipo_anuncio' => '', 'tipo_vivienda' => '', 'titulo' => '', 'texto' => '',
    'pais' => '', 'ciudad' => '', 'precio' => '', 'superficie' => '',
    'habitaciones' => '', 'banos' => '', 'planta' => '', 'anio' => ''
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($v) as $campo) {
        $v[$campo] = trim(post($campo));
    }
    $tipoAnuncio = validar_entero_formulario($v['tipo_anuncio'], 1, 32767);
    $tipoVivienda = validar_entero_formulario($v['tipo_vivienda'], 1, 32767);
    $pais = validar_entero_formulario($v['pais'], 1, 2147483647);
    $precio = validar_decimal_formulario($v['precio'], 0, 99999999.99);
    $superficie = $v['superficie'] === '' ? 0 : validar_decimal_formulario($v['superficie'], 0, 999999.99);
    $habitaciones = $v['habitaciones'] === '' ? 0 : validar_entero_formulario($v['habitaciones'], 0, 2147483647);
    $banos = $v['banos'] === '' ? 0 : validar_entero_formulario($v['banos'], 0, 2147483647);
    $planta = $v['planta'] === '' ? 0 : validar_entero_formulario($v['planta'], -2147483648, 2147483647);
    $anio = $v['anio'] === '' ? 0 : validar_entero_formulario($v['anio'], 1800, (int) date('Y'));

    if ($tipoAnuncio === null) $errores['tipo_anuncio'] = 'Selecciona un tipo de anuncio.';
    if ($tipoVivienda === null) $errores['tipo_vivienda'] = 'Selecciona un tipo de vivienda.';
    if (!escrito($v['titulo'])) $errores['titulo'] = 'El título es obligatorio.';
    if (mb_strlen($v['titulo'], 'UTF-8') > 150) $errores['titulo'] = 'El título no puede superar los 150 caracteres.';
    if (!escrito($v['texto'])) $errores['texto'] = 'El texto es obligatorio.';
    if ($pais === null) $errores['pais'] = 'Selecciona un país.';
    if (!escrito($v['ciudad'])) $errores['ciudad'] = 'La ciudad es obligatoria.';
    if (mb_strlen($v['ciudad'], 'UTF-8') > 100) $errores['ciudad'] = 'La ciudad no puede superar los 100 caracteres.';
    if ($precio === null) $errores['precio'] = 'El precio no es válido.';
    if ($superficie === null) $errores['superficie'] = 'La superficie no es válida.';
    if ($habitaciones === null) $errores['habitaciones'] = 'El número de habitaciones no es válido.';
    if ($banos === null) $errores['banos'] = 'El número de baños no es válido.';
    if ($planta === null) $errores['planta'] = 'La planta no es válida.';
    if ($anio === null) $errores['anio'] = 'El año no es válido.';

    if (!$errores) {
        try {
            $conexion = conectar_bd();
            $idUsuario = (int) (isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 0);
            $stmtUsuario = $conexion->prepare('SELECT 1 FROM Usuarios WHERE IdUsuario = ?');
            $stmtUsuario->bind_param('i', $idUsuario);
            $stmtUsuario->execute();
            $existeUsuario = $stmtUsuario->get_result()->num_rows === 1;
            $stmtUsuario->close();
            if ($existeUsuario) {
                $stmt = $conexion->prepare(
                    'INSERT INTO Anuncios (TAnuncio, TVivienda, FPrincipal, Alternativo, Titulo, Precio, Texto, Ciudad, Pais, Superficie, NHabitaciones, NBanyos, Planta, Anyo, Usuario)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $fprincipal = '';
                $alternativo = '';
                $stmt->bind_param(
                    'iisssdssidiiiii',
                    $tipoAnuncio, $tipoVivienda, $fprincipal, $alternativo, $v['titulo'], $precio,
                    $v['texto'], $v['ciudad'], $pais, $superficie, $habitaciones, $banos, $planta, $anio, $idUsuario
                );
                $stmt->execute();
                $idAnuncio = $conexion->insert_id;
                $stmt->close();
                $conexion->close();
                redirigir('anadir_foto.php', array('id' => $idAnuncio));
            } else {
                $conexion->close();
                $errorBD = 'No se ha encontrado el usuario actual.';
            }
        } catch (Throwable $e) {
            error_log('Error al crear anuncio: ' . $e->getMessage());
            $errorBD = 'No se ha podido crear el anuncio.';
        }
    }
}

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
<?php foreach ($errores as $error): ?>
        <p class="mensaje-error" role="alert"><?= e($error) ?></p>
<?php endforeach; ?>
        <form action="<?= e(enlace('crear_anuncio.php')) ?>" method="post" novalidate>
          <div>
            <label for="tipo_anuncio">Tipo de anuncio *</label>
            <select name="tipo_anuncio" id="tipo_anuncio">
              <option value="">-- Selecciona un tipo --</option>
<?php foreach ($tiposAnuncio as $tipo): ?>
              <option value="<?= e((string) $tipo['IdTAnuncio']) ?>"<?= $v['tipo_anuncio'] === (string) $tipo['IdTAnuncio'] ? ' selected' : '' ?>><?= e($tipo['NomTAnuncio']) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="tipo_vivienda">Tipo de vivienda *</label>
            <select name="tipo_vivienda" id="tipo_vivienda">
              <option value="">-- Selecciona un tipo --</option>
<?php foreach ($tiposVivienda as $vivienda): ?>
              <option value="<?= e((string) $vivienda['IdTVivienda']) ?>"<?= $v['tipo_vivienda'] === (string) $vivienda['IdTVivienda'] ? ' selected' : '' ?>><?= e($vivienda['NomTVivienda']) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="titulo">Título *</label>
            <input type="text" name="titulo" id="titulo" maxlength="150" value="<?= e($v['titulo']) ?>" />
          </div>
          <div>
            <label for="texto">Texto *</label>
            <textarea name="texto" id="texto" rows="5"><?= e($v['texto']) ?></textarea>
          </div>
          <div>
            <label for="pais">País *</label>
            <select name="pais" id="pais">
              <option value="">-- Selecciona un país --</option>
<?php foreach ($paises as $pais): ?>
              <option value="<?= e((string) $pais['IdPais']) ?>"<?= $v['pais'] === (string) $pais['IdPais'] ? ' selected' : '' ?>><?= e($pais['NomPais']) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="ciudad">Ciudad *</label>
            <input type="text" name="ciudad" id="ciudad" maxlength="100" value="<?= e($v['ciudad']) ?>" />
          </div>
          <div>
            <label for="precio">Precio (€) *</label>
            <input type="text" inputmode="decimal" name="precio" id="precio" value="<?= e($v['precio']) ?>" />
          </div>
          <div>
            <label for="superficie">Superficie (m²)</label>
            <input type="text" inputmode="numeric" name="superficie" id="superficie" value="<?= e($v['superficie']) ?>" />
          </div>
          <div>
            <label for="habitaciones">Número de habitaciones</label>
            <input type="text" inputmode="numeric" name="habitaciones" id="habitaciones" value="<?= e($v['habitaciones']) ?>" />
          </div>
          <div>
            <label for="banos">Número de baños</label>
            <input type="text" inputmode="numeric" name="banos" id="banos" value="<?= e($v['banos']) ?>" />
          </div>
          <div>
            <label for="planta">Planta</label>
            <input type="text" inputmode="numeric" name="planta" id="planta" value="<?= e($v['planta']) ?>" />
          </div>
          <div>
            <label for="anio">Año de construcción</label>
            <input type="text" inputmode="numeric" name="anio" id="anio" value="<?= e($v['anio']) ?>" />
          </div>
          <button type="submit">Crear anuncio</button>
        </form>
        <p><a class="boton" href="<?= e(enlace('index_log.php')) ?>">Volver a mi panel</a></p>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>