<?php
require_once 'inc/funciones.php';
// Si ya hay sesión (o se está recordando al usuario) no hace falta identificarse otra vez
if (usuario_actual() !== null) {
    redirigir('index_log.php');
}
$mensajes = array(
    'vacio'        => 'Debes escribir el nombre de usuario y la contraseña. No pueden estar vacíos ni contener sólo espacios en blanco o tabuladores.',
    'credenciales' => 'El nombre de usuario o la contraseña no son correctos.',
    'acceso'       => 'Debes iniciar sesión para acceder a la parte privada.',
);
// Flashdata: el error y el usuario escrito llegan por la sesión (se borran al leerlos), no por la URL
$codigo = flash_pull('login_error');
$usuarioEscrito = flash_pull('login_usuario', '');
$mensaje = (is_string($codigo) && isset($mensajes[$codigo])) ? $mensajes[$codigo] : '';
$title = 'Iniciar Sesión';
$css = array('login', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <div class="container">
        <h1>Iniciar Sesión</h1>
        <hr />
        <p>Introduce tus credenciales para acceder a tu panel de usuario. Todos los campos son obligatorios.</p>
<?php if ($mensaje !== ''): ?>
        <p class="mensaje-error" role="alert"><?= e($mensaje) ?></p>
<?php endif; ?>
        <form id="form-login" action="control_acceso.php" method="post" novalidate>
          <div>
            <label for="usuario">Nombre de usuario: *</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($usuarioEscrito) ?>"
              placeholder="Ingresar nombre de usuario..." autofocus autocomplete="username" />
          </div>
          <div>
            <label for="contrasena">Contraseña: *</label>
            <input type="password" id="contrasena" name="contrasena"
              placeholder="Ingresar contraseña..." autocomplete="current-password" />
          </div>
          <div class="recordar">
            <input type="checkbox" id="recordar" name="recordar" value="1" />
            <label for="recordar">Recordarme en este equipo (90 días)</label>
          </div>
          <p class="ayuda">No actives esta opción en un ordenador compartido.</p>
          <button type="submit">Iniciar Sesión</button>
        </form>
        <p>¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>
