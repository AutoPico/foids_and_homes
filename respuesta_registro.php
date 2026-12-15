<?php
require_once 'inc/funciones.php';
require_once 'inc/select_paises.php';
require_once 'inc/validacion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('registro.php');
}

$datos = array();
foreach (array('usuario', 'email', 'sexo', 'fecha', 'pais', 'ciudad') as $campo) {
    $datos[$campo] = trim(post($campo));
}
$password = post('password');
$password2 = post('password2');

$errores = array();
if (!validar_usuario_formulario($datos['usuario'])) $errores[] = 'usuario_vacio';
if (!validar_clave_formulario($password)) $errores[] = 'password_vacio';
if ($password !== $password2) $errores[] = 'no_coinciden';
if (!validar_email_formulario($datos['email'])) $errores[] = 'email_invalido';
if (mb_strlen($datos['ciudad'], 'UTF-8') > 100) $errores[] = 'ciudad_invalida';
$sexos = array('hombre' => 1, 'mujer' => 2, 'otro' => 3);
if (!isset($sexos[$datos['sexo']])) $errores[] = 'sexo_vacio';
$fechaNacimiento = validar_fecha_formulario($datos['fecha']);
if ($fechaNacimiento === null) $errores[] = 'fecha_invalida';
$paisId = validar_entero_formulario($datos['pais'], 1, 2147483647);
if ($paisId === null) $errores[] = 'pais_invalido';

if ($errores) {
    flash_set('registro_err', $errores);
    flash_set('registro_datos', $datos);
    redirigir('registro.php');
}

$fotoRuta = null;
if (isset($_FILES['pfp']) && isset($_FILES['pfp']['error']) && $_FILES['pfp']['error'] !== UPLOAD_ERR_NO_FILE) {
    $subida = subir_imagen_segura('pfp', 'img/perfiles', $datos['usuario']);
    if (!$subida['ok']) {
        flash_set('registro_err', array('registro_error'));
        flash_set('registro_datos', $datos);
        flash_set('registro_foto_error', $subida['error']);
        redirigir('registro.php');
    }
    $fotoRuta = $subida['ruta'];
}

try {
    $conexion = conectar_bd();
    $stmtPais = $conexion->prepare('SELECT 1 FROM Paises WHERE IdPais = ?');
    $stmtPais->bind_param('i', $paisId);
    $stmtPais->execute();
    if ($stmtPais->get_result()->num_rows !== 1) {
        $stmtPais->close();
        $conexion->close();
        if ($fotoRuta !== null) {
            borrar_archivo_seguro($fotoRuta);
        }
        flash_set('registro_err', array('pais_invalido'));
        flash_set('registro_datos', $datos);
        redirigir('registro.php');
    }
    $stmtPais->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conexion->prepare(
        'INSERT INTO Usuarios (NomUsuario, Clave, Email, Sexo, FNacimiento, Ciudad, Pais, Foto, Estilo)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)'
    );
    $ciudad = $datos['ciudad'];
    $sexoId = $sexos[$datos['sexo']];
    $stmt->bind_param('sssissis', $datos['usuario'], $hash, $datos['email'], $sexoId, $fechaNacimiento, $ciudad, $paisId, $fotoRuta);
    $stmt->execute();
    $stmt->close();
    $conexion->close();
} catch (mysqli_sql_exception $e) {
    if ($fotoRuta !== null) {
        borrar_archivo_seguro($fotoRuta);
    }
    error_log('Error al registrar usuario: ' . $e->getMessage());
    flash_set('registro_err', array($e->getCode() === 1062 ? 'usuario_existe' : 'registro_error'));
    flash_set('registro_datos', $datos);
    redirigir('registro.php');
}

$sexos = array('hombre' => 'Hombre', 'mujer' => 'Mujer', 'otro' => 'Otro');
$paisesLista = array();
foreach (obtener_paises() as $p) {
    $paisesLista[(string) $p['IdPais']] = $p['NomPais'];
}

$title = 'Registro completado';
$css = array('respuesta_folleto');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <div>
        <h1>Registro completado</h1>
        <p>Tus datos de registro se han recibido correctamente.</p>
      </div>
      <section>
        <h2>Resumen de tu registro</h2>
        <ul>
          <li><strong>Nombre de usuario:</strong> <?= e($datos['usuario']) ?></li>
          <li><strong>Contraseña:</strong> recibida correctamente (no se muestra por seguridad)</li>
          <li><strong>Email:</strong> <?= e($datos['email'] !== '' ? $datos['email'] : 'No indicado') ?></li>
          <li><strong>Sexo:</strong> <?= e(isset($sexos[$datos['sexo']]) ? $sexos[$datos['sexo']] : 'No indicado') ?></li>
          <li><strong>Fecha de nacimiento:</strong> <?= e($datos['fecha'] !== '' ? $datos['fecha'] : 'No indicada') ?></li>
          <li><strong>País:</strong> <?= e(isset($paisesLista[$datos['pais']]) ? $paisesLista[$datos['pais']] : 'No indicado') ?></li>
          <li><strong>Ciudad:</strong> <?= e($datos['ciudad'] !== '' ? $datos['ciudad'] : 'No indicada') ?></li>
<?php if ($fotoRuta !== null): ?>
          <li><strong>Fotografía:</strong><br /><img src="<?= e($fotoRuta) ?>" alt="Foto de perfil seleccionada" width="120" height="120" /></li>
<?php endif; ?>
        </ul>
      </section>
      <a class="boton" href="login.php">Iniciar sesión</a>
    </main>
<?php require_once 'inc/pie.php'; ?>