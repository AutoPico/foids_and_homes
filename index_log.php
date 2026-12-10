<?php
require_once 'inc/funciones.php';
$usuario = usuario_obligatorio();

// Conexión a la BD 'pibd' con mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$ultimosAnuncios = [];
$errorBD = null;

try {
    $mysqliLog = conectar_bd();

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
        <section aria-labelledby="titulo-panel">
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

        <h2>Recomendaciones</h2>
<?php if ($errorBD !== null): ?>
        <p class="error"><?= e($errorBD) ?></p>
<?php else: ?>
    <?php require 'inc/tarjetas.php'; ?>
<?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>