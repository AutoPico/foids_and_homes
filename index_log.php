<?php
require_once 'inc/funciones.php';
$usuario = usuario_obligatorio();

// Conexión a la BD 'pibd' con mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$ultimosAnuncios = [];
$errorBD = null;
$anuncioEscogido = null;
$consejoEscogido = null;

try {
    $mysqliLog = conectar_bd();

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
        shuffle($escogidos);
        foreach ($escogidos as $escogido) {
            $stmtEscogido = $mysqliLog->prepare(
                'SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio, a.Ciudad, p.NomPais
                 FROM Anuncios a INNER JOIN Paises p ON a.Pais = p.IdPais
                 WHERE a.IdAnuncio = ?'
            );
            $stmtEscogido->bind_param('i', $escogido['id']);
            $stmtEscogido->execute();
            $fila = $stmtEscogido->get_result()->fetch_assoc();
            $stmtEscogido->close();
            if ($fila) {
                $anuncioEscogido = $fila;
                $anuncioEscogido['Persona'] = $escogido['nombre'];
                $anuncioEscogido['Comentario'] = $escogido['comentario'];
                break;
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

    $limite = 5;
    $stmt = $mysqliLog->prepare(
        "SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio,
                a.Ciudad, a.FRegistro, p.NomPais
         FROM Anuncios a
         INNER JOIN Paises p ON a.Pais = p.IdPais
         ORDER BY a.FRegistro DESC
         LIMIT ?"
    );
    $stmt->bind_param('i', $limite);
    $stmt->execute();
    $resultado = $stmt->get_result();
    while ($fila = $resultado->fetch_assoc()) {
        $ultimosAnuncios[] = $fila;
    }
    $resultado->close();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar recomendaciones en index_log.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar los anuncios en este momento.';
} finally {
    if (isset($mysqliLog) && $mysqliLog instanceof mysqli) {
        $mysqliLog->close();
    }
}

$title = 'Panel de usuario';
$css = array('index');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <section class="panel-usuario" aria-labelledby="titulo-panel">
            <h1 id="titulo-panel">Mi Panel de Usuario</h1>
            <p class="saludo"><?= e(saludo($usuario)) ?></p>
            <nav aria-label="Menú de usuario registrado">
                <ul>
                    <li><a href="<?= e(enlace('mis_datos.php')) ?>">Modificar mis datos</a></li>
                    <li><a href="<?= e(enlace('configurar.php')) ?>">Configurar el estilo de la página</a></li>
                    <li><a href="<?= e(enlace('darse_baja.php')) ?>">Darse de baja</a></li>
                    <li><a href="<?= e(enlace('mis_anuncios.php')) ?>">Mis anuncios</a></li>
                    <li><a href="<?= e(enlace('crear_anuncio.php')) ?>">Crear un anuncio nuevo</a></li>
                    <li><a href="<?= e(enlace('anadir_foto.php')) ?>">Añadir foto a un anuncio</a></li>
                    <li><a href="<?= e(enlace('mis_mensajes.php')) ?>">Mis mensajes (Enviados y Recibidos)</a></li>
                    <li><a href="<?= e(enlace('solicitar_folleto.php')) ?>">Solicitar folleto publicitario</a></li>
                    <li><a href="salir.php">Salir (Cerrar sesión)</a></li>
                </ul>
            </nav>
        </section>

        <form action="resultados.php" method="get">
            <label for="busc_log">Búsqueda rápida:</label>
            <input type="text" id="busc_log" name="busqueda">
            <button type="submit">Buscar</button>
        </form>

        <section class="seleccion-expertos" aria-labelledby="titulo-anuncio-escogido-log">
            <h2 id="titulo-anuncio-escogido-log">Anuncio escogido</h2>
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
        <section class="consejo-compra" aria-labelledby="titulo-consejo-log">
            <h2 id="titulo-consejo-log">Consejo de compra/venta</h2>
<?php if ($consejoEscogido): ?>
            <p><strong>Categoría:</strong> <?= e($consejoEscogido['categoria']) ?></p>
            <p><strong>Importancia:</strong> <?= e($consejoEscogido['importancia']) ?></p>
            <p><?= e($consejoEscogido['descripcion']) ?></p>
<?php else: ?>
            <p>No hay consejos disponibles.</p>
<?php endif; ?>
        </section>

        <h2>Recomendaciones</h2>
<?php if ($errorBD !== null): ?>
        <p class="error"><?= e($errorBD) ?></p>
<?php else: ?>
    <?php require 'inc/tarjetas.php'; ?>
<?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>