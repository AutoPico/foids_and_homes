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

try {
    $mysqli = conectar_bd();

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
        <h1>Recomendaciones</h1>

        <!-- [CAMBIO 3] Gestión de error de BD y renderizado dinámico de los 5 anuncios -->
        <?php if ($errorBD !== null): ?>
            <p class="error"><?= htmlspecialchars($errorBD, ENT_QUOTES, 'UTF-8') ?></p>
        <?php else: ?>
            <?php require 'inc/tarjetas.php'; ?>
        <?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>