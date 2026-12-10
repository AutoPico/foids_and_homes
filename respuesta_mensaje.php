<?php
require_once 'inc/funciones.php';
usuario_obligatorio();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index_log.php');
}
$id = id_valido(post('id'));
$tipos = array('mas_informacion' => 'Más información', 'solicitar_cita' => 'Solicitar una cita', 'comunicar_oferta' => 'Comunicar una oferta');
$tipo = post('tipo_mensaje');
$texto = trim(post('texto_mensaje'));

// Validación: tipo de mensaje válido y algo escrito en el texto
$errores = array();
if (!isset($tipos[$tipo])) {
    $errores[] = 'El tipo de mensaje no es válido.';
}
if ($texto === '') {
    $errores[] = 'Debes escribir el texto del mensaje.';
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
        <p><a href="<?= e(enlace('mensaje.php', array('id' => $id === null ? 1 : $id))) ?>">Volver al formulario</a></p>
<?php else: ?>
        <h1>Mensaje enviado con éxito</h1>
        <p>Tu mensaje ha sido enviado correctamente al anunciante. Aquí tienes un resumen de tu consulta:</p>
        <section>
            <p><strong>Tipo de mensaje:</strong> <?= e($tipos[$tipo]) ?></p>
            <p><strong>Texto del mensaje:</strong> "<?= nl2br(e($texto)) ?>"</p>
        </section>
        <p><a href="<?= e(enlace('index_log.php')) ?>">Volver a la página principal</a></p>
        <p><a href="<?= e(enlace('mis_mensajes.php')) ?>">Ver mi bandeja de mensajes</a></p>
<?php endif; ?>
    </main>
<?php require_once 'inc/pie.php'; ?>
