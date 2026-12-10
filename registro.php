<?php
require_once 'inc/funciones.php';
require_once 'inc/select_paises.php';

$mensajes = array(
    'usuario_vacio'   => 'El nombre de usuario es obligatorio.',
    'password_vacio'  => 'La contraseña es obligatoria.',
    'password2_vacio' => 'Debes repetir la contraseña.',
    'no_coinciden'    => 'La contraseña y la repetición de la contraseña no coinciden.',
);
// Flashdata: errores y datos escritos antes llegan por la sesión (se borran al leerlos), no por la URL
$errores = array();
$codigos = flash_pull('registro_err', array());
if (is_array($codigos)) {
    foreach ($codigos as $codigo) {
        if (is_string($codigo) && isset($mensajes[$codigo])) {
            $errores[$codigo] = $mensajes[$codigo];
        }
    }
}
$errUsuario = isset($errores['usuario_vacio']) ? $errores['usuario_vacio'] : '';
$errPassword = isset($errores['password_vacio']) ? $errores['password_vacio'] : '';
$errPassword2 = isset($errores['password2_vacio']) ? $errores['password2_vacio'] : (isset($errores['no_coinciden']) ? $errores['no_coinciden'] : '');

// Datos escritos antes (se vuelven a mostrar para poder corregirlos)
$anteriores = flash_pull('registro_datos', array());
$v = array();
foreach (array('usuario', 'email', 'sexo', 'fecha', 'pais', 'ciudad') as $campo) {
    $v[$campo] = (is_array($anteriores) && isset($anteriores[$campo]) && is_string($anteriores[$campo])) ? $anteriores[$campo] : '';
}
$marca = function ($mensaje) {
    return $mensaje !== '' ? ' class="input-error" aria-invalid="true"' : '';
};

$title = 'Registrarse';
$css = array('registro', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <div class="container">
        <h1>Registrarse</h1>
        <hr />
        <p>Introduce tus credenciales para crear una cuenta. Rellenar todos los campos obligatorios (*).</p>
<?php if ($errores): ?>
        <p class="mensaje-error" role="alert">Hay errores en el formulario. Revísalos y vuelve a enviarlo.</p>
<?php endif; ?>
        <form action="respuesta_registro.php" method="post" id="form-registro" novalidate>
          <div>
            <label for="usuario">Nombre de usuario *</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($v['usuario']) ?>"<?= $marca($errUsuario) ?>
              placeholder="Ingresar nombre de usuario" autocomplete="username" aria-describedby="err-usuario" />
            <span id="err-usuario" class="mensaje-error"><?= e($errUsuario) ?></span>
          </div>
          <div>
            <label for="password">Contraseña *</label>
            <input type="password" name="password" id="password"<?= $marca($errPassword) ?>
              placeholder="Ingresar contraseña..." autocomplete="new-password" aria-describedby="err-password" />
            <span id="err-password" class="mensaje-error"><?= e($errPassword) ?></span>
          </div>
          <div>
            <label for="password2">Confirmar contraseña *</label>
            <input type="password" name="password2" id="password2"<?= $marca($errPassword2) ?>
              placeholder="Ingresar de nuevo la contraseña..." autocomplete="new-password" aria-describedby="err-password2" />
            <span id="err-password2" class="mensaje-error"><?= e($errPassword2) ?></span>
          </div>
          <div>
            <label for="email">Email</label>
            <input type="text" name="email" id="email" value="<?= e($v['email']) ?>" placeholder="ejemplo@dominio.com" autocomplete="email" />
          </div>
          <fieldset class="sexo" id="fieldset-sexo">
            <legend>Sexo</legend>
            <div class="radio-option">
              <input type="radio" name="sexo" id="sexo_h" value="hombre"<?= $v['sexo'] === 'hombre' ? ' checked' : '' ?> />
              <label for="sexo_h">Hombre</label>
            </div>
            <div class="radio-option">
              <input type="radio" name="sexo" id="sexo_m" value="mujer"<?= $v['sexo'] === 'mujer' ? ' checked' : '' ?> />
              <label for="sexo_m">Mujer</label>
            </div>
            <div class="radio-option">
              <input type="radio" name="sexo" id="sexo_w" value="otro"<?= $v['sexo'] === 'otro' ? ' checked' : '' ?> />
              <label for="sexo_w">Otro</label>
            </div>
          </fieldset>
          <div>
            <label for="fecha">Fecha de nacimiento</label>
            <input type="text" name="fecha" id="fecha" value="<?= e($v['fecha']) ?>" placeholder="dd/mm/aaaa" inputmode="numeric" maxlength="10" />
          </div>
          <div>
            <label for="pais">País</label>
            <?php render_select_paises($v['pais']); ?>
          </div>
          <div>
            <label for="ciudad">Ciudad</label>
            <input type="text" name="ciudad" id="ciudad" value="<?= e($v['ciudad']) ?>" />
          </div>
          <div>
            <label for="pfp">Foto de perfil</label>
            <input type="file" name="pfp" id="pfp" accept="image/*" />
          </div>
          <button type="submit">Registrarse</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>