<?php
require_once 'inc/funciones.php';
require_once 'inc/validacion.php';
usuario_obligatorio();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index_log.php');
}
$id = id_valido(post('id'));
$tipo = validar_entero_formulario(post('tipo_mensaje'), 1, 32767);
$texto = trim(post('texto_mensaje'));
$tipoNombre = '';

$errores = array();
if ($id === null) {
    $errores[] = 'El anuncio no es válido.';
}
if ($tipo === null) {
    $errores[] = 'El tipo de mensaje no es válido.';
}
if ($texto === '') {
    $errores[] = 'Debes escribir el texto del mensaje.';
}
if (strlen($texto) > 4000) {
    $errores[] = 'El mensaje no puede superar los 4000 caracteres.';
}

if (!$errores) {
    try {
        $conexion = conectar_bd();
        $stmt = $conexion->prepare(
            'SELECT a.IdAnuncio, u.IdUsuario AS Destino
             FROM Anuncios a INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario
             WHERE a.IdAnuncio = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $anuncio = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $stmtTipo = $conexion->prepare('SELECT NomTMensaje FROM TiposMensajes WHERE IdTMensaje = ?');
        $stmtTipo->bind_param('i', $tipo);
        $stmtTipo->execute();
        $tipoFila = $stmtTipo->get_result()->fetch_assoc();
        $stmtTipo->close();
        if ($tipoFila) {
            $tipoNombre = (string) $tipoFila['NomTMensaje'];
        }
        $stmtOrigen = $conexion->prepare('SELECT IdUsuario FROM Usuarios WHERE NomUsuario = ?');
        $usuario = usuario_actual();
        $stmtOrigen->bind_param('s', $usuario);
        $stmtOrigen->execute();
        $origen = $stmtOrigen->get_result()->fetch_assoc();
        $stmtOrigen->close();
        if (!$anuncio || !$tipoFila || !$origen) {
            $errores[] = 'Los datos del mensaje no son válidos.';
        } else {
            $stmt = $conexion->prepare(
                'INSERT INTO Mensajes (TMensaje, Texto, Anuncio, UsuOrigen, UsuDestino) VALUES (?, ?, ?, ?, ?)'
            );
            $idOrigen = (int) $origen['IdUsuario'];
            $idDestino = (int) $anuncio['Destino'];
            $stmt->bind_param('isiii', $tipo, $texto, $id, $idOrigen, $idDestino);
            $stmt->execute();
            $stmt->close();
        }
        $conexion->close();
    } catch (mysqli_sql_exception $e) {
        error_log('Error al insertar mensaje: ' . $e->getMessage());
        $errores[] = 'No se ha podido enviar el mensaje.';
    }
}
if ($errores) {
    http_response_code(422);
}
$title = $errores ? 'Error al enviar el mensaje' : 'Mensaje enviado';
$css = array('respuesta_mensaje', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
<?php if ($errores): ?>
        <h1>No se ha podido enviar el mensaje</h1>
        <section role="alert">
<?php foreach ($errores as $error): ?>
            <p class="mensaje-error"><?= e($error) ?></p>
<?php endforeach; ?>
        </section>
        <p><a class="boton" href="<?= e(enlace('mensaje.php', array('id' => $id === null ? 1 : $id))) ?>">Volver al formulario</a></p>
<?php else: ?>
        <h1>Mensaje enviado con éxito</h1>
        <p>Tu mensaje ha sido enviado correctamente al anunciante. Aquí tienes un resumen de tu consulta:</p>
        <section>
            <p><strong>Tipo de mensaje:</strong> <?= e($tipoNombre) ?></p>
            <p><strong>Texto del mensaje:</strong> "<?= nl2br(e($texto)) ?>"</p>
        </section>
        <p><a class="boton" href="<?= e(enlace('index_log.php')) ?>">Volver a la página principal</a></p>
        <p><a class="boton" href="<?= e(enlace('mis_mensajes.php')) ?>">Ver mi bandeja de mensajes</a></p>
<?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>
