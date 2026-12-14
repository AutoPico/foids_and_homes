<?php
require_once 'inc/funciones.php';
$title = 'Inicio';
$css = array('index');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';

// Conexión a la BD 'pibd' con mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$ultimosAnuncios = [];
$errorBD = null;
$anuncioEscogido = null;
$consejoEscogido = null;

try {
    $mysqli = conectar_bd();

    $rutaEscogidos = __DIR__ . '/data/anuncios_escogidos.txt';
    if (is_file($rutaEscogidos) && is_readable($rutaEscogidos)) {
        $lineas = file($rutaEscogidos, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $escogidos = array();
        if ($lineas !== false) {
            foreach ($lineas as $linea) {
                $partes = explode('|', $linea, 3);
                if (count($partes) === 3) {
                    $id = filter_var(trim($partes[0]), FILTER_VALIDATE_INT);
                    $nombre = trim($partes[1]);
                    $comentario = trim($partes[2]);
                    if ($id !== false && $id > 0 && $nombre !== '' && $comentario !== '') {
                        $escogidos[] = array('id' => (int) $id, 'nombre' => $nombre, 'comentario' => $comentario);
                    }
                }
            }
        }
        if ($escogidos) {
            shuffle($escogidos);
            foreach ($escogidos as $escogido) {
                $stmt = $mysqli->prepare(
                    'SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio, a.Ciudad, p.NomPais
                     FROM Anuncios a INNER JOIN Paises p ON a.Pais = p.IdPais
                     WHERE a.IdAnuncio = ?'
                );
                $stmt->bind_param('i', $escogido['id']);
                $stmt->execute();
                $fila = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                if ($fila) {
                    $anuncioEscogido = $fila;
                    $anuncioEscogido['Persona'] = $escogido['nombre'];
                    $anuncioEscogido['Comentario'] = $escogido['comentario'];
                    break;
                }
            }
        }
    }

    $rutaConsejos = __DIR__ . '/data/consejos.json';
    if (is_file($rutaConsejos) && is_readable($rutaConsejos)) {
        $consejos = json_decode(file_get_contents($rutaConsejos), true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($consejos)) {
            $validos = array();
            foreach ($consejos as $consejo) {
                if (isset($consejo['categoria'], $consejo['importancia'], $consejo['descripcion'])
                    && is_string($consejo['categoria'])
                    && is_string($consejo['importancia'])
                    && is_string($consejo['descripcion'])
                    && trim($consejo['descripcion']) !== '') {
                    $validos[] = $consejo;
                }
            }
            if ($validos) {
                $consejoEscogido = $validos[random_int(0, count($validos) - 1)];
            }
        }
    }

    // ----- CONSULTAS SELECT ----- //
    $sql = "SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio,
                   a.Ciudad, a.FRegistro, p.NomPais
            FROM Anuncios a
            INNER JOIN Paises p ON a.Pais = p.IdPais
            ORDER BY a.FRegistro DESC
            LIMIT 5";

    $resultado = $mysqli->query($sql);
    while ($fila = $resultado->fetch_assoc()) {
        $ultimosAnuncios[] = $fila;
    }
    $resultado->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar los últimos 5 anuncios en index.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar los últimos anuncios en este momento.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}
?>
    <main id="contenido">
        <form action="resultados.php" method="get">
            <label for="busc">Búsqueda rápida:</label>
            <input type="text" id="busc" name="busqueda">
            <button type="submit">Buscar</button>
        </form>
        <section class="seleccion-expertos" aria-labelledby="titulo-anuncio-escogido">
            <h2 id="titulo-anuncio-escogido">Anuncio escogido</h2>
<?php if ($anuncioEscogido): ?>
            <article>
                <img src="<?= e(imagen_web($anuncioEscogido['FPrincipal'])) ?>"
                     alt="<?= e($anuncioEscogido['Alternativo']) ?>" />
                <h3><?= e($anuncioEscogido['Titulo']) ?></h3>
                <p><?= e($anuncioEscogido['Ciudad']) ?>, <?= e($anuncioEscogido['NomPais']) ?> -
                   <?= e((string) $anuncioEscogido['Precio']) ?> €</p>
                <p><strong><?= e($anuncioEscogido['Persona']) ?> opina:</strong>
                   <?= e($anuncioEscogido['Comentario']) ?></p>
            </article>
<?php else: ?>
            <p>No existen anuncios escogidos disponibles.</p>
<?php endif; ?>
        </section>
        <section class="consejo-compra" aria-labelledby="titulo-consejo">
            <h2 id="titulo-consejo">Consejo de compra/venta</h2>
<?php if ($consejoEscogido): ?>
            <p><strong>Categoría:</strong> <?= e($consejoEscogido['categoria']) ?></p>
            <p><strong>Importancia:</strong> <?= e($consejoEscogido['importancia']) ?></p>
            <p><?= e($consejoEscogido['descripcion']) ?></p>
<?php else: ?>
            <p>No hay consejos disponibles.</p>
<?php endif; ?>
        </section>
        <h1>Recomendaciones</h1>

        <!-- [CAMBIO 3] Gestión de error de BD y renderizado dinámico de los 5 anuncios -->
        <?php if ($errorBD !== null): ?>
            <p class="error"><?= htmlspecialchars($errorBD, ENT_QUOTES, 'UTF-8') ?></p>
        <?php else: ?>
            <?php require 'inc/tarjetas.php'; ?>
        <?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>