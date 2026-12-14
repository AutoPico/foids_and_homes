<?php
require_once 'inc/funciones.php';
require_once 'inc/select_paises.php';
require_once 'inc/validacion.php';

$mensajes = array(
    'usuario_vacio'   => 'El nombre de usuario es obligatorio.',
    'password_vacio'  => 'La contraseña no cumple los requisitos. ' . requisitos_clave_formulario(),
    'password2_vacio' => 'Debes repetir la contraseña.',
    'no_coinciden'    => 'La contraseña y la repetición de la contraseña no coinciden.',
    'email_invalido'  => 'La dirección de correo electrónico no es válida.',
    'sexo_vacio'      => 'Debes seleccionar un sexo.',
    'fecha_invalida'  => 'La fecha no es válida o no tienes 18 años cumplidos.',
    'pais_invalido'   => 'El país seleccionado no es válido.',
    'usuario_existe'  => 'El nombre de usuario ya existe.',
    'ciudad_invalida' => 'La ciudad no puede superar los 100 caracteres.',
    'registro_error'  => 'No se ha podido completar el registro. Inténtalo de nuevo.',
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
$errEmail = isset($errores['email_invalido']) ? $errores['email_invalido'] : '';
$errSexo = isset($errores['sexo_vacio']) ? $errores['sexo_vacio'] : '';
$errFecha = isset($errores['fecha_invalida']) ? $errores['fecha_invalida'] : '';
$errPais = isset($errores['pais_invalido']) ? $errores['pais_invalido'] : '';
$errUsuarioExiste = isset($errores['usuario_existe']) ? $errores['usuario_existe'] : '';
$errRegistro = isset($errores['registro_error']) ? $errores['registro_error'] : '';
$errCiudad = isset($errores['ciudad_invalida']) ? $errores['ciudad_invalida'] : '';
$errFoto = flash_pull('registro_foto_error', '');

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
<?php if ($errUsuarioExiste !== ''): ?>
        <p class="mensaje-error" role="alert"><?= e($errUsuarioExiste) ?></p>
<?php endif; ?>
<?php if ($errRegistro !== ''): ?>
        <p class="mensaje-error" role="alert"><?= e($errRegistro) ?></p>
<?php endif; ?>
<?php if (is_string($errFoto) && $errFoto !== ''): ?>
        <p class="mensaje-error" role="alert"><?= e($errFoto) ?></p>
<?php endif; ?>
<?php endif; ?>
        <form action="respuesta_registro.php" method="post" id="form-registro" enctype="multipart/form-data" novalidate>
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
            <small class="ayuda"><?= e(requisitos_clave_formulario()) ?></small>
          </div>
          <div>
            <label for="password2">Confirmar contraseña *</label>
            <input type="password" name="password2" id="password2"<?= $marca($errPassword2) ?>
              placeholder="Ingresar de nuevo la contraseña..." autocomplete="new-password" aria-describedby="err-password2" />
            <span id="err-password2" class="mensaje-error"><?= e($errPassword2) ?></span>
          </div>
          <div>
            <label for="email">Email</label>
            <input type="text" name="email" id="email" value="<?= e($v['email']) ?>"<?= $marca($errEmail) ?> placeholder="ejemplo@dominio.com" autocomplete="email" aria-describedby="err-email" />
            <span id="err-email" class="mensaje-error"><?= e($errEmail) ?></span>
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
            <span class="mensaje-error"><?= e($errSexo) ?></span>
          </fieldset>
          <div>
            <label for="fecha">Fecha de nacimiento</label>
            <input type="text" name="fecha" id="fecha" value="<?= e($v['fecha']) ?>"<?= $marca($errFecha) ?> placeholder="dd/mm/aaaa" inputmode="numeric" maxlength="10" aria-describedby="err-fecha" />
            <span id="err-fecha" class="mensaje-error"><?= e($errFecha) ?></span>
          </div>
          <div>
            <label for="pais">País</label>
            <?php render_select_paises($v['pais']); ?>
            <span class="mensaje-error"><?= e($errPais) ?></span>
          </div>
          <div>
            <label for="ciudad">Ciudad</label>
            <input type="text" name="ciudad" id="ciudad" maxlength="100" value="<?= e($v['ciudad']) ?>" />
            <span class="mensaje-error"><?= e($errCiudad) ?></span>
          </div>
          <div>
            <label for="pfp">Foto de perfil</label>
            <input type="file" name="pfp" id="pfp" accept="image/*" />
            <small class="ayuda">Opcional. Formatos admitidos: JPG, PNG, GIF y WebP.</small>
          </div>
          <button type="submit">Registrarse</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>