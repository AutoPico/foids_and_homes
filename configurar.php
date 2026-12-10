<?php
require_once 'inc/funciones.php';
usuario_obligatorio();

$estilos = [];
$errorBD = null;
$conexion = null;

try {
    $conexion = conectar_bd();
    $resultado = $conexion->query('SELECT IdEstilo, Nombre, Descripcion, Fichero FROM Estilos ORDER BY IdEstilo ASC');
    while ($fila = $resultado->fetch_assoc()) {
        $estilos[] = $fila;
    }
    $resultado->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar configurar.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar los estilos en este momento.';
} finally {
    if ($conexion instanceof mysqli) {
        $conexion->close();
    }
}

$estiloActual = estilo_actual();

$title = 'Configurar el estilo';
$css = array('configurar');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
        <section class="estilos" aria-labelledby="titulo-estilos">
            <h1 id="titulo-estilos">Configurar el estilo de la página</h1>
            <p><a href="<?= e(enlace('index_log.php')) ?>"><span aria-hidden="true">⬅</span> Volver a mi panel</a></p>
            <p>Estos son los estilos disponibles. Por ahora el estilo asignado a tu cuenta no se puede cambiar desde aquí.</p>
<?php if ($errorBD !== null): ?>
            <p class="error"><?= e($errorBD) ?></p>
<?php elseif (empty($estilos)): ?>
            <p>No hay estilos disponibles.</p>
<?php else: ?>
            <p>Total de estilos: <strong><?= e(count($estilos)) ?></strong></p>
            <ul>
    <?php foreach ($estilos as $estilo): ?>
                <li<?= $estilo['Nombre'] === $estiloActual ? ' class="actual"' : '' ?>>
                    <h2><?= e($estilo['Nombre']) ?><?= $estilo['Nombre'] === $estiloActual ? ' <span>(tu estilo actual)</span>' : '' ?></h2>
                    <p><?= e($estilo['Descripcion']) ?></p>
                    <p class="fichero">Hoja de estilo: <?= e($estilo['Fichero']) ?></p>
                </li>
    <?php endforeach; ?>
            </ul>
<?php endif; ?>
        </section>
    </main>
<?php require_once 'inc/pie.php'; ?>
