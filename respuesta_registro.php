<?php
require_once 'inc/funciones.php';
require_once 'inc/select_paises.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('registro.php');
}

$datos = array();
foreach (array('usuario', 'email', 'sexo', 'fecha', 'pais', 'ciudad') as $campo) {
    $datos[$campo] = trim(post($campo));
}
$password = post('password');
$password2 = post('password2');

// Validación: usuario, contraseña y repetir contraseña escritos, y contraseñas iguales
$errores = array();
if (!escrito($datos['usuario'])) {
    $errores[] = 'usuario_vacio';
}
if (!escrito($password)) {
    $errores[] = 'password_vacio';
}
if (!escrito($password2)) {
    $errores[] = 'password2_vacio';
}
if (escrito($password) && escrito($password2) && $password !== $password2) {
    $errores[] = 'no_coinciden';
}
if ($errores) {
    flash_set('registro_err', $errores);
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
        </ul>
      </section>
      <a href="login.php">Iniciar sesión</a>
    </main>
<?php require_once 'inc/pie.php'; ?>