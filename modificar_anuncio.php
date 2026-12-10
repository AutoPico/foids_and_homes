<?php
require_once 'inc/funciones.php';
require_once 'inc/validacion.php';

$usuarioActual = usuario_obligatorio();
$id = id_valido(get('id'));
if ($id === null) {
    redirigir('404.php');
}
if (!anuncio_es_del_usuario($id, $usuarioActual)) {
    redirigir('404.php');
}

$errores = array();
$errorBD = null;
$tiposAnuncio = array();
$tiposVivienda = array();
$paises = array();
$v = array();

try {
    $conexion = conectar_bd();
    $stmt = $conexion->prepare(
        'SELECT TAnuncio, TVivienda, Titulo, Precio, Texto, Ciudad, Pais, Superficie,
                NHabitaciones, NBanyos, Planta, Anyo
         FROM Anuncios WHERE IdAnuncio = ?'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$fila) {
        $conexion->close();
        redirigir('404.php');
    }
    $v = array(
        'tipo_anuncio' => (string) $fila['TAnuncio'],
        'tipo_vivienda' => (string) $fila['TVivienda'],
        'titulo' => (string) $fila['Titulo'],
        'texto' => (string) $fila['Texto'],
        'pais' => (string) $fila['Pais'],
        'ciudad' => (string) $fila['Ciudad'],
        'precio' => (string) $fila['Precio'],
        'superficie' => (string) $fila['Superficie'],
        'habitaciones' => (string) $fila['NHabitaciones'],
        'banos' => (string) $fila['NBanyos'],
        'planta' => (string) $fila['Planta'],
        'anio' => (string) $fila['Anyo']
    );

    $resultado = $conexion->query('SELECT IdTAnuncio, NomTAnuncio FROM TiposAnuncios ORDER BY NomTAnuncio');
    while ($item = $resultado->fetch_assoc()) $tiposAnuncio[] = $item;
    $resultado->close();
    $resultado = $conexion->query('SELECT IdTVivienda, NomTVivienda FROM TiposViviendas ORDER BY NomTVivienda');
    while ($item = $resultado->fetch_assoc()) $tiposVivienda[] = $item;
    $resultado->close();
    $resultado = $conexion->query('SELECT IdPais, NomPais FROM Paises ORDER BY NomPais');
    while ($item = $resultado->fetch_assoc()) $paises[] = $item;
    $resultado->close();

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
            $stmt = $conexion->prepare(
                'UPDATE Anuncios SET TAnuncio = ?, TVivienda = ?, Titulo = ?, Precio = ?, Texto = ?, Ciudad = ?,
                 Pais = ?, Superficie = ?, NHabitaciones = ?, NBanyos = ?, Planta = ?, Anyo = ? WHERE IdAnuncio = ?'
            );
            $stmt->bind_param(
                'iisdssidiiiii',
                $tipoAnuncio, $tipoVivienda, $v['titulo'], $precio, $v['texto'], $v['ciudad'],
                $pais, $superficie, $habitaciones, $banos, $planta, $anio, $id
            );
            $stmt->execute();
            $stmt->close();
            $conexion->close();
            flash_set('aviso', 'El anuncio se ha actualizado.');
            redirigir('ver_anuncio.php', array('id' => $id));
        }
    }
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar o modificar anuncio: ' . $e->getMessage());
    $errorBD = 'No se ha podido procesar el anuncio.';
} finally {
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }
}

$title = 'Modificar anuncio';
$css = array('registro', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <div class="container">
        <h1>Modificar anuncio</h1>
<?php if ($errorBD !== null): ?>
        <p class="mensaje-error" role="alert"><?= e($errorBD) ?></p>
<?php endif; ?>
<?php foreach ($errores as $error): ?>
        <p class="mensaje-error" role="alert"><?= e($error) ?></p>
<?php endforeach; ?>
        <form action="<?= e(enlace('modificar_anuncio.php', array('id' => $id))) ?>" method="post" novalidate>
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
<?php foreach ($tiposVivienda as $tipo): ?>
              <option value="<?= e((string) $tipo['IdTVivienda']) ?>"<?= $v['tipo_vivienda'] === (string) $tipo['IdTVivienda'] ? ' selected' : '' ?>><?= e($tipo['NomTVivienda']) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div><label for="titulo">Título *</label><input type="text" name="titulo" id="titulo" maxlength="150" value="<?= e($v['titulo']) ?>" /></div>
          <div><label for="texto">Texto *</label><textarea name="texto" id="texto" rows="5"><?= e($v['texto']) ?></textarea></div>
          <div>
            <label for="pais">País *</label>
            <select name="pais" id="pais">
              <option value="">-- Selecciona un país --</option>
<?php foreach ($paises as $pais): ?>
              <option value="<?= e((string) $pais['IdPais']) ?>"<?= $v['pais'] === (string) $pais['IdPais'] ? ' selected' : '' ?>><?= e($pais['NomPais']) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div><label for="ciudad">Ciudad *</label><input type="text" name="ciudad" id="ciudad" maxlength="100" value="<?= e($v['ciudad']) ?>" /></div>
          <div><label for="precio">Precio (€) *</label><input type="text" name="precio" id="precio" value="<?= e($v['precio']) ?>" /></div>
          <div><label for="superficie">Superficie (m²)</label><input type="text" name="superficie" id="superficie" value="<?= e($v['superficie']) ?>" /></div>
          <div><label for="habitaciones">Número de habitaciones</label><input type="text" name="habitaciones" id="habitaciones" value="<?= e($v['habitaciones']) ?>" /></div>
          <div><label for="banos">Número de baños</label><input type="text" name="banos" id="banos" value="<?= e($v['banos']) ?>" /></div>
          <div><label for="planta">Planta</label><input type="text" name="planta" id="planta" value="<?= e($v['planta']) ?>" /></div>
          <div><label for="anio">Año de construcción</label><input type="text" name="anio" id="anio" value="<?= e($v['anio']) ?>" /></div>
          <button type="submit">Guardar cambios</button>
        </form>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>
