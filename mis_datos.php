<?php
require_once 'inc/funciones.php';
require_once 'inc/select_paises.php';
require_once 'inc/validacion.php';

$usuarioActual = usuario_obligatorio();

$datos = null;
$errorBD = null;
$errorFormulario = null;
$valoresFormulario = null;
$conexion = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioActual = usuario_actual();
    $actual = buscar_usuario_bd($usuarioActual);
    $currentPassword = post('clave_actual');
    $nuevoUsuario = trim(post('usuario'));
    $nuevoEmail = trim(post('email'));
    $nuevoSexo = trim(post('sexo'));
    $nuevaFecha = trim(post('fecha'));
    $nuevoPais = trim(post('pais'));
    $nuevaCiudad = trim(post('ciudad'));
    $nuevaClave = post('password');
    $repetidaClave = post('password2');
    $eliminarFoto = post('eliminar_foto') === '1';
    $errores = array();
    $sexos = array('hombre' => 1, 'mujer' => 2, 'otro' => 3);
    $valoresFormulario = array(
        'NomUsuario' => $nuevoUsuario,
        'Email' => $nuevoEmail,
        'Sexo' => isset($sexos[$nuevoSexo]) ? $sexos[$nuevoSexo] : 0,
        'FNacimiento' => $nuevaFecha,
        'Pais' => $nuevoPais,
        'Ciudad' => $nuevaCiudad
    );

    if (!$actual || !verificar_clave_usuario($currentPassword, $actual['Clave'])) {
        $errores[] = 'La contraseña actual no es correcta.';
    }
    if (!validar_usuario_formulario($nuevoUsuario)) {
        $errores[] = 'El nombre de usuario no cumple el formato requerido.';
    }
    if (!validar_email_formulario($nuevoEmail)) {
        $errores[] = 'La dirección de correo electrónico no es válida.';
    }
    if (!isset($sexos[$nuevoSexo])) {
        $errores[] = 'Debes seleccionar un sexo.';
    }
    $fechaNacimiento = validar_fecha_formulario($nuevaFecha);
    if ($fechaNacimiento === null) {
        $errores[] = 'La fecha no es válida o no tienes 18 años cumplidos.';
    }
    $paisId = validar_entero_formulario($nuevoPais, 1, 2147483647);
    if ($paisId === null) {
        $errores[] = 'El país seleccionado no es válido.';
    }
    if (mb_strlen($nuevaCiudad, 'UTF-8') > 100) {
        $errores[] = 'La ciudad no puede superar los 100 caracteres.';
    }
    if ($nuevaClave !== '' || $repetidaClave !== '') {
        if (!validar_clave_formulario($nuevaClave)) {
            $errores[] = 'La nueva contraseña no cumple los requisitos. ' . requisitos_clave_formulario();
        } elseif ($nuevaClave !== $repetidaClave) {
            $errores[] = 'Las contraseñas nuevas no coinciden.';
        }
    }

    $fotoNueva = $actual && isset($actual['Foto']) ? $actual['Foto'] : null;
    $fotoSubida = null;
    if (isset($_FILES['pfp']) && isset($_FILES['pfp']['error']) && $_FILES['pfp']['error'] !== UPLOAD_ERR_NO_FILE) {
        $subida = subir_imagen_segura('pfp', 'img/perfiles', $nuevoUsuario !== '' ? $nuevoUsuario : $usuarioActual);
        if (!$subida['ok']) {
            $errores[] = $subida['error'];
        } else {
            $fotoNueva = $subida['ruta'];
            $fotoSubida = $subida['ruta'];
        }
    } elseif ($eliminarFoto) {
        $fotoNueva = null;
    }

    if (!$errores) {
        try {
            $conexion = conectar_bd();
            $stmtPais = $conexion->prepare('SELECT 1 FROM Paises WHERE IdPais = ?');
            $stmtPais->bind_param('i', $paisId);
            $stmtPais->execute();
            if ($stmtPais->get_result()->num_rows !== 1) {
                throw new mysqli_sql_exception('País inexistente');
            }
            $stmtPais->close();

            $stmtUsuario = $conexion->prepare('SELECT 1 FROM Usuarios WHERE NomUsuario = ? AND IdUsuario <> ?');
            $idActual = (int) $actual['IdUsuario'];
            $stmtUsuario->bind_param('si', $nuevoUsuario, $idActual);
            $stmtUsuario->execute();
            if ($stmtUsuario->get_result()->num_rows !== 0) {
                $errores[] = 'El nombre de usuario ya existe.';
                $stmtUsuario->close();
                $conexion->close();
                if ($fotoSubida !== null) {
                    borrar_archivo_seguro($fotoSubida);
                }
            } else {
                $stmtUsuario->close();
                $clave = $nuevaClave !== '' ? password_hash($nuevaClave, PASSWORD_DEFAULT) : $actual['Clave'];
                $sexoId = $sexos[$nuevoSexo];
                $stmt = $conexion->prepare(
                    'UPDATE Usuarios SET NomUsuario = ?, Clave = ?, Email = ?, Sexo = ?, FNacimiento = ?, Ciudad = ?, Pais = ?, Foto = ? WHERE IdUsuario = ?'
                );
                $stmt->bind_param('sssissisi', $nuevoUsuario, $clave, $nuevoEmail, $sexoId, $fechaNacimiento, $nuevaCiudad, $paisId, $fotoNueva, $idActual);
                $stmt->execute();
                $stmt->close();
                $conexion->close();
                if (isset($actual['Foto']) && $actual['Foto'] !== $fotoNueva && strpos((string) $actual['Foto'], 'img/perfiles/') === 0) {
                    borrar_archivo_seguro($actual['Foto']);
                }
                if ($nuevoUsuario !== $usuarioActual || $nuevaClave !== '') {
                    if (isset($_COOKIE[COOKIE_RECORDAR]) && is_string($_COOKIE[COOKIE_RECORDAR])) {
                        $hash = hash('sha256', $_COOKIE[COOKIE_RECORDAR]);
                        tokens_actualizar(function (&$tokens) use ($hash) {
                            unset($tokens[$hash]);
                        });
                    }
                    borrar_cookie(COOKIE_RECORDAR);
                }
                $_SESSION['usuario'] = $nuevoUsuario;
                $_SESSION['id_usuario'] = $idActual;
                flash_set('aviso', 'Tus datos se han actualizado.');
                redirigir('mis_datos.php');
            }
        } catch (mysqli_sql_exception $e) {
            if ($fotoSubida !== null) {
                borrar_archivo_seguro($fotoSubida);
            }
            error_log('Error al actualizar datos: ' . $e->getMessage());
            $errorFormulario = 'No se han podido guardar los datos.';
        } finally {
            if ($conexion instanceof mysqli) {
                $conexion->close();
            }
        }
    }
    if ($errores) {
        if (isset($fotoSubida) && $fotoSubida !== null) {
            borrar_archivo_seguro($fotoSubida);
        }
        $errorFormulario = implode(' ', $errores);
    }
}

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

$datosFormulario = $datos;
if ($datosFormulario !== null && $valoresFormulario !== null) {
    $datosFormulario = array_merge($datosFormulario, $valoresFormulario);
}

// Datos actuales preparados para mostrarlos en el formulario
$sexoActual = '';
$fechaActual = '';
if ($datosFormulario !== null) {
    $sexos = array(1 => 'hombre', 2 => 'mujer', 3 => 'otro'); // valor guardado en Usuarios.Sexo
    $sexoActual = isset($sexos[(int) $datosFormulario['Sexo']]) ? $sexos[(int) $datosFormulario['Sexo']] : '';
    if ($valoresFormulario !== null) {
        $fechaActual = (string) $datosFormulario['FNacimiento'];
    } else {
        $fecha = DateTime::createFromFormat('Y-m-d', (string) $datosFormulario['FNacimiento']);
        $fechaActual = $fecha ? $fecha->format('d/m/Y') : '';
    }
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
<?php if ($errorFormulario !== null): ?>
        <p class="mensaje-error" role="alert"><?= e($errorFormulario) ?></p>
<?php endif; ?>
        <p>Estos son tus datos de registro. Para guardar cambios debes introducir tu contraseña actual.</p>
        <form id="form-datos" action="mis_datos.php" method="post" enctype="multipart/form-data" novalidate>
          <div>
            <label for="usuario">Nombre de usuario</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($datosFormulario['NomUsuario']) ?>" autocomplete="username" />
          </div>
          <div>
            <label for="password">Nueva contraseña</label>
            <input type="password" name="password" id="password" placeholder="Déjala vacía para no cambiarla" autocomplete="new-password" />
            <small class="ayuda"><?= e(requisitos_clave_formulario()) ?></small>
          </div>
          <div>
            <label for="password2">Repetir nueva contraseña</label>
            <input type="password" name="password2" id="password2" placeholder="Repite la nueva contraseña" autocomplete="new-password" />
          </div>
          <div>
            <label for="email">Email</label>
            <input type="text" name="email" id="email" value="<?= e($datosFormulario['Email']) ?>" autocomplete="email" />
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
            <?php render_select_paises($datosFormulario['Pais']); ?>
          </div>
          <div>
            <label for="ciudad">Ciudad</label>
            <input type="text" name="ciudad" id="ciudad" maxlength="100" value="<?= e($datosFormulario['Ciudad']) ?>" />
          </div>
          <div>
            <p>Foto de perfil actual:</p>
            <img src="<?= e(imagen_web($datos['Foto'], 'img/pfp.jpg')) ?>" alt="Foto de perfil de <?= e($datos['NomUsuario']) ?>" width="120" height="120" />
            <label for="pfp">Cambiar foto de perfil</label>
            <input type="file" name="pfp" id="pfp" accept="image/*" />
            <label><input type="checkbox" name="eliminar_foto" value="1" /> Eliminar foto de perfil</label>
          </div>
          <div>
            <label for="clave_actual">Contraseña actual *</label>
            <input type="password" name="clave_actual" id="clave_actual" autocomplete="current-password" />
          </div>
          <button type="submit">Guardar cambios</button>
        </form>
        <p><a class="boton" href="<?= e(enlace('index_log.php')) ?>"><span aria-hidden="true">⬅</span> Volver a mi panel</a></p>
<?php endif; ?>
      </div>
    </main>
<?php require_once 'inc/pie.php'; ?>
