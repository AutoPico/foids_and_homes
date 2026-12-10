<?php
/* Página de control de acceso: no es visible, sólo valida y redirige. */
require_once 'inc/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('login.php');
}

$usuario = post('usuario');
$password = post('contrasena');
$recordar = post('recordar') === '1';

// 1. Los dos campos deben tener algo escrito (no vale sólo espacios o tabuladores)
if (!escrito($usuario) || !escrito($password)) {
    flash_set('login_error', 'vacio');
    flash_set('login_usuario', $usuario);
    redirigir('login.php');
}

// 2. Buscar usuario en la BD y verificar contraseña
try {
    $filaUsuario = buscar_usuario_bd($usuario);
} catch (mysqli_sql_exception $e) {
    error_log('Error en login contra BD: ' . $e->getMessage());
    flash_set('login_error', 'credenciales');
    flash_set('login_usuario', $usuario);
    redirigir('login.php');
}

if ($filaUsuario === null || !verificar_clave_usuario($password, $filaUsuario['Clave'])) {
    flash_set('login_error', 'credenciales');
    flash_set('login_usuario', $usuario);
    redirigir('login.php');
}

// 3. Usuario válido: abrir sesión en BD (y cookie "Recordarme" si procede)
if (!autenticar_usuario($filaUsuario['NomUsuario'], $recordar)) {
    flash_set('login_error', 'credenciales');
    flash_set('login_usuario', $usuario);
    redirigir('login.php');
}

redirigir('index_log.php');