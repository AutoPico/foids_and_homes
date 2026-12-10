<?php
require_once 'inc/funciones.php';
usuario_opcional();

// Datos que ha escrito el usuario en la búsqueda rápida o en el formulario de búsqueda
$campos = array(
    'busqueda' => 'Búsqueda rápida', 'pais' => 'País', 'ciudad' => 'Ciudad / Población',
    'tipo_anuncio' => 'Tipo de anuncio', 'tipo_vivienda' => 'Tipo de vivienda',
    'precio_min' => 'Precio mínimo', 'precio_max' => 'Precio máximo', 'fecha' => 'Fecha de publicación',
);
$criterios = array();
foreach ($campos as $campo => $etiqueta) {
    if (trim(get($campo)) !== '') {
        $criterios[$etiqueta] = trim(get($campo));
    }
}

// Conexión a la BD 'pibd' con mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$anuncios = [];
$errorBD = null;

// Construcción de la consulta
$sql = "SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio,
               a.Ciudad, a.Superficie, a.FRegistro,
               p.NomPais, ta.NomTAnuncio, tv.NomTVivienda,
               u.NomUsuario, u.Foto AS FotoUsuario
        FROM Anuncios a
        INNER JOIN Paises p ON a.Pais = p.IdPais
        INNER JOIN TiposAnuncios ta ON a.TAnuncio = ta.IdTAnuncio
        INNER JOIN TiposViviendas tv ON a.TVivienda = tv.IdTVivienda
        INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario";

$condiciones = [];
$tiposParam = '';
$parametros = [];

$busquedaRapida = trim(get('busqueda'));

try {
    $mysqli = conectar_bd();

    if ($busquedaRapida !== '') {
        // IGNORAR UN, UNA, EN, DE (evitar que se busque por palabras vacías o muy comunes)
        // y pasar a minúsculas
        $textoLimpio = mb_strtolower($busquedaRapida, 'UTF-8');
        $palabras = preg_split('/\s+/u', $textoLimpio, -1, PREG_SPLIT_NO_EMPTY);
        $ignoradas = ['un', 'una', 'en', 'de'];
        $terminos = [];

        foreach ($palabras as $palabra) {
            if (!in_array($palabra, $ignoradas, true)) {
                $terminos[] = $palabra;
            }
        }

        // 1º término -> Tipo de vivienda, 2º término -> Tipo de anuncio, 3º término -> Ciudad
        if (isset($terminos[0])) {
            $condiciones[] = "LOWER(tv.NomTVivienda) LIKE ?";
            $tiposParam .= 's';
            $parametros[] = '%' . $terminos[0] . '%';
        }
        if (isset($terminos[1])) {
            $condiciones[] = "LOWER(ta.NomTAnuncio) LIKE ?";
            $tiposParam .= 's';
            $parametros[] = '%' . $terminos[1] . '%';
        }
        if (isset($terminos[2])) {
            $condiciones[] = "LOWER(a.Ciudad) LIKE ?";
            $tiposParam .= 's';
            $parametros[] = '%' . $terminos[2] . '%';
        }
    } else {
        // Filtros del formulario
        $pais = trim(get('pais'));
        if ($pais !== '' && ctype_digit($pais)) {
            $condiciones[] = "a.Pais = ?";
            $tiposParam .= 'i';
            $parametros[] = (int)$pais;
        }

        $ciudad = trim(get('ciudad'));
        if ($ciudad !== '') {
            $condiciones[] = "LOWER(a.Ciudad) LIKE ?";
            $tiposParam .= 's';
            $parametros[] = '%' . mb_strtolower($ciudad, 'UTF-8') . '%';
        }

        $tipoAnuncio = trim(get('tipo_anuncio'));
        if ($tipoAnuncio !== '' && ctype_digit($tipoAnuncio)) {
            $condiciones[] = "a.TAnuncio = ?";
            $tiposParam .= 'i';
            $parametros[] = (int)$tipoAnuncio;
        }

        $tipoVivienda = trim(get('tipo_vivienda'));
        if ($tipoVivienda !== '' && ctype_digit($tipoVivienda)) {
            $condiciones[] = "a.TVivienda = ?";
            $tiposParam .= 'i';
            $parametros[] = (int)$tipoVivienda;
        }

        $precioMin = trim(get('precio_min'));
        if ($precioMin !== '' && is_numeric($precioMin)) {
            $condiciones[] = "a.Precio >= ?";
            $tiposParam .= 'd';
            $parametros[] = (float)$precioMin;
        }

        $precioMax = trim(get('precio_max'));
        if ($precioMax !== '' && is_numeric($precioMax)) {
            $condiciones[] = "a.Precio <= ?";
            $tiposParam .= 'd';
            $parametros[] = (float)$precioMax;
        }

        $fecha = trim(get('fecha'));
        if ($fecha !== '') {
            $condiciones[] = "DATE(a.FRegistro) >= ?";
            $tiposParam .= 's';
            $parametros[] = $fecha;
        }
    }

    if (!empty($condiciones)) {
        $sql .= " WHERE " . implode(" AND ", $condiciones);
    }
    $sql .= " ORDER BY a.FRegistro DESC";

    $stmt = $mysqli->prepare($sql);
    if ($tiposParam !== '') {
        $stmt->bind_param($tiposParam, ...$parametros);
    }
    $stmt->execute();

    $resultado = $stmt->get_result();
    while ($fila = $resultado->fetch_assoc()) {
        $anuncios[] = $fila;
    }
    $resultado->close();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error en búsqueda de anuncios: ' . $e->getMessage());
    $errorBD = 'Ha ocurrido un error al buscar anuncios en la base de datos.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}

$title = 'Resultados de búsqueda';
$css = array('resultados');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <section class="resultados" aria-label="Lista de resultados">
            <div class="criterios">
                <h1>Datos de la búsqueda</h1>
<?php if ($criterios): ?>
                <dl>
<?php foreach ($criterios as $etiqueta => $valor): ?>
                    <dt><?= e($etiqueta) ?></dt>
                    <dd><?= e($valor) ?></dd>
<?php endforeach; ?>
                </dl>
<?php else: ?>
                <p>No has indicado ningún criterio de búsqueda.</p>
<?php endif; ?>
            </div>

            <!-- [CAMBIO 4] Sustitución de anuncios estáticos por resultados de la BD -->
<?php if ($errorBD !== null): ?>
            <p class="error"><?= htmlspecialchars($errorBD, ENT_QUOTES, 'UTF-8') ?></p>
<?php elseif (empty($anuncios)): ?>
            <p>No se han encontrado anuncios que coincidan con los criterios indicados.</p>
<?php else: ?>
    <?php foreach ($anuncios as $anuncio): ?>
            <a href="<?= e(enlace('detalle_anuncio.php', array('id' => $anuncio['IdAnuncio']))) ?>">
                <article class="publicacion">
                    <img src="<?= htmlspecialchars($anuncio['FPrincipal'], ENT_QUOTES, 'UTF-8') ?>"
                         alt="<?= htmlspecialchars($anuncio['Alternativo'], ENT_QUOTES, 'UTF-8') ?>" />
                    <h3><?= htmlspecialchars($anuncio['Titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <div class="bloque_usuario">
                        <img src="<?= htmlspecialchars($anuncio['FotoUsuario'] ?: 'img/pfp.jpg', ENT_QUOTES, 'UTF-8') ?>"
                             alt="Foto de perfil de <?= htmlspecialchars($anuncio['NomUsuario'], ENT_QUOTES, 'UTF-8') ?>"
                             class="pfp" />
                        <h4><?= htmlspecialchars($anuncio['NomUsuario'], ENT_QUOTES, 'UTF-8') ?></h4>
                    </div>
                    <p><?= htmlspecialchars($anuncio['Ciudad'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><?= htmlspecialchars($anuncio['NomPais'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><?= htmlspecialchars($anuncio['FRegistro'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><?= htmlspecialchars((string)$anuncio['Superficie'], ENT_QUOTES, 'UTF-8') ?> m2</p>
                    <h3><?= htmlspecialchars((string)$anuncio['Precio'], ENT_QUOTES, 'UTF-8') ?> €</h3>
                </article>
            </a>
    <?php endforeach; ?>
<?php endif; ?>
            <button type="button">MOSTRAR MÁS</button>
        </section>
    </main>
<?php require_once 'inc/pie.php'; ?>