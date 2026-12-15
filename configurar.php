<?php
require_once 'inc/funciones.php';
require_once 'inc/validacion.php';
usuario_obligatorio();

$estilos = [];
$errorBD = null;
$conexion = null;
$estiloActualId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idEstilo = validar_entero_formulario(post('estilo'), 1, 2147483647);
    if ($idEstilo !== null) {
        try {
            $conexion = conectar_bd();
            $stmt = $conexion->prepare('SELECT Nombre FROM Estilos WHERE IdEstilo = ?');
            $stmt->bind_param('i', $idEstilo);
            $stmt->execute();
            $filaEstilo = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($filaEstilo) {
                $stmt = $conexion->prepare('UPDATE Usuarios SET Estilo = ? WHERE NomUsuario = ?');
                $usuario = usuario_actual();
                $stmt->bind_param('is', $idEstilo, $usuario);
                $stmt->execute();
                $stmt->close();
                $_SESSION['estilo'] = $filaEstilo['Nombre'];
                flash_set('aviso', 'Se ha guardado el nuevo estilo.');
                $conexion->close();
                redirigir('configurar.php');
            }
        } catch (mysqli_sql_exception $e) {
            error_log('Error al guardar estilo: ' . $e->getMessage());
            $errorBD = 'No se ha podido guardar el estilo.';
        } finally {
            if ($conexion instanceof mysqli) {
                $conexion->close();
            }
        }
    } else {
        $errorBD = 'El estilo seleccionado no es válido.';
    }
}

try {
    $conexion = conectar_bd();
    $resultado = $conexion->query('SELECT IdEstilo, Nombre, Descripcion, Fichero FROM Estilos ORDER BY IdEstilo ASC');
    while ($fila = $resultado->fetch_assoc()) {
        $estilos[] = $fila;
    }
    $resultado->close();
    $stmt = $conexion->prepare('SELECT Estilo FROM Usuarios WHERE IdUsuario = ?');
    $idUsuario = (int) $_SESSION['id_usuario'];
    $stmt->bind_param('i', $idUsuario);
    $stmt->execute();
    $filaUsuario = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($filaUsuario) {
        $estiloActualId = (int) $filaUsuario['Estilo'];
    }
    $estilosUnicos = array();
    foreach ($estilos as $estilo) {
        $nombre = $estilo['Nombre'];
        if (!isset($estilosUnicos[$nombre]) || (int) $estilo['IdEstilo'] === $estiloActualId) {
            $estilosUnicos[$nombre] = $estilo;
        }
    }
    $estilos = array_values($estilosUnicos);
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
            <p><a class="boton" href="<?= e(enlace('index_log.php')) ?>"><span aria-hidden="true">⬅</span> Volver a mi panel</a></p>
            <p class="introduccion-estilos">Elige cómo quieres ver la web. Tu selección quedará guardada para tus próximas visitas.</p>
<?php if ($errorBD !== null): ?>
            <p class="error"><?= e($errorBD) ?></p>
<?php elseif (empty($estilos)): ?>
            <p>No hay estilos disponibles.</p>
<?php else: ?>
            <form class="form-estilos" action="configurar.php" method="post">
                <fieldset class="lista-estilos">
                    <legend>Selecciona un estilo</legend>
                    <ul>
    <?php foreach ($estilos as $estilo): ?>
                        <li class="opcion-estilo<?= (int) $estilo['IdEstilo'] === $estiloActualId ? ' actual' : '' ?>">
                            <label class="tarjeta-estilo">
                                <input type="radio" name="estilo" value="<?= e((string) $estilo['IdEstilo']) ?>"<?= (int) $estilo['IdEstilo'] === $estiloActualId ? ' checked' : '' ?> />
                                <span class="contenido-estilo">
                                    <strong><?= e(ucfirst($estilo['Nombre'])) ?></strong>
                                    <span><?= e($estilo['Descripcion']) ?></span>
                                    <?php if ((int) $estilo['IdEstilo'] === $estiloActualId): ?>
                                    <span class="etiqueta-actual">Estilo actual</span>
                                    <?php endif; ?>
                                </span>
                            </label>
                        </li>
    <?php endforeach; ?>
                    </ul>
                </fieldset>
                <button class="boton-estilos" type="submit">Guardar mi estilo</button>
            </form>
<?php endif; ?>
        </section>
    </main>
<?php require_once 'inc/pie.php'; ?>
