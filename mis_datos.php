<?php
require_once 'inc/funciones.php';
require_once 'inc/select_paises.php';

$usuarioActual = usuario_obligatorio();

$datos = null;
$errorBD = null;
$conexion = null;

try {
    $conexion = conectar_bd();
    $stmt = $conexion->prepare(
        'SELECT NomUsuario, Email, Sexo, FNacimiento, Ciudad, Pais, Foto
         FROM Usuarios WHERE NomUsuario = ?'
    );
    $stmt->bind_param('s', $usuarioActual);
    $stmt->execute();
    $res = $stmt->get_result();
    $datos = $res->fetch_assoc();
    $res->close();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar mis_datos.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar tus datos en este momento.';
} finally {
    if ($conexion instanceof mysqli) {
        $conexion->close();
    }
}

if ($errorBD === null && $datos === null) {
    redirigir('404.php');
}

// Datos actuales preparados para mostrarlos en el formulario
$sexoActual = '';
$fechaActual = '';
if ($datos !== null) {
    $sexos = array(1 => 'hombre', 2 => 'mujer', 3 => 'otro'); // valor guardado en Usuarios.Sexo
    $sexoActual = isset($sexos[(int) $datos['Sexo']]) ? $sexos[(int) $datos['Sexo']] : '';
    $fecha = DateTime::createFromFormat('Y-m-d', (string) $datos['FNacimiento']);
    $fechaActual = $fecha ? $fecha->format('d/m/Y') : '';
}

$title = 'Mis datos';
$css = array('registro', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <div class="container">
        <h1>Mis datos</h1>
        <hr />
<?php if ($errorBD !== null): ?>
        <p class="mensaje-error" role="alert"><?= e($errorBD) ?></p>
<?php else: ?>
        <p>Estos son tus datos de registro. La modificación de los datos se activará en una próxima práctica.</p>
        <form id="form-datos" action="mis_datos.php" method="post" novalidate>
          <div>
            <label for="usuario">Nombre de usuario</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($datos['NomUsuario']) ?>" autocomplete="username" />
          </div>
          <div>
            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" placeholder="Déjala vacía para no cambiarla" autocomplete="new-password" />
          </div>
          <div>
            <label for="password2">Confirmar contraseña</label>
            <input type="password" name="password2" id="password2" placeholder="Repite la nueva contraseña" autocomplete="new-password" />
          </div>
          <div>
            <label for="email">Email</label>
            <input type="text" name="email" id="email" value="<?= e($datos['Email']) ?>" autocomplete="email" />
          </div>
          <fieldset class="sexo" id="fieldset-sexo">
            <legend>Sexo</legend>
            <div class="radio-option">
              <input type="radio" name="sexo" id="sexo_h" value="hombre"<?= $sexoActual === 'hombre' ? ' checked' : '' ?> />
              <label for="sexo_h">Hombre</label>
            </div>
            <div class="radio-option">
              <input type="radio" name="sexo" id="sexo_m" value="mujer"<?= $sexoActual === 'mujer' ? ' checked' : '' ?> />
              <label for="sexo_m">Mujer</label>
            </div>
            <div class="radio-option">
              <input type="radio" name="sexo" id="sexo_w" value="otro"<?= $sexoActual === 'otro' ? ' checked' : '' ?> />
              <label for="sexo_w">Otro</label>
            </div>
          </fieldset>
          <div>
            <label for="fecha">Fecha de nacimiento</label>
            <input type="text" name="fecha" id="fecha" value="<?= e($fechaActual) ?>" placeholder="dd/mm/aaaa" inputmode="numeric" maxlength="10" />
          </div>
          <div>
            <label for="pais">País</label>
            <?php render_select_paises($datos['Pais']); ?>
          </div>
          <div>
            <label for="ciudad">Ciudad</label>
            <input type="text" name="ciudad" id="ciudad" value="<?= e($datos['Ciudad']) ?>" />
          </div>
          <div>
            <p>Foto de perfil actual:</p>
            <img src="<?= e($datos['Foto'] ?: 'img/pfp.jpg') ?>" alt="Foto de perfil de <?= e($datos['NomUsuario']) ?>" width="120" height="120" />
            <label for="pfp">Cambiar foto de perfil</label>
            <input type="file" name="pfp" id="pfp" accept="image/*" />
          </div>
          <button type="submit" disabled>Guardar cambios (próximamente)</button>
        </form>
        <p><a href="<?= e(enlace('index_log.php')) ?>"><span aria-hidden="true">⬅</span> Volver a mi panel</a></p>
<?php endif; ?>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>
