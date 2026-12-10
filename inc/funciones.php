<?php
/* Funciones comunes de la aplicación */
date_default_timezone_set('Europe/Madrid');
const FOTOS_POR_PAGINA = 3;

/** Escapa un valor para mostrarlo en HTML (previene XSS). */
function e($value)
{
    if ($value === null) {
        return '';
    }
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function imagen_web($ruta, $respaldo = 'img/imagen1.jpg')
{
    $raiz = realpath(__DIR__ . '/..');
    foreach (array($ruta, $respaldo) as $candidata) {
        if (!is_string($candidata) || $candidata === '' || $raiz === false) {
            continue;
        }
        $candidata = str_replace('\\', '/', $candidata);
        $archivo = realpath($raiz . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($candidata, '/')));
        if ($archivo !== false
            && is_file($archivo)
            && strpos($archivo, $raiz . DIRECTORY_SEPARATOR) === 0) {
            return $candidata;
        }
    }
    return $respaldo;
}

function get($clave)
{
    return (isset($_GET[$clave]) && is_string($_GET[$clave])) ? $_GET[$clave] : '';
}

function post($clave)
{
    return (isset($_POST[$clave]) && is_string($_POST[$clave])) ? $_POST[$clave] : '';
}

/** Texto realmente escrito: no vale vacío ni sólo espacios/tabuladores. */
function escrito($valor)
{
    return trim($valor) !== '';
}

/** Redirección en el servidor (URL absoluta, como exige HTTP/1.1). */
function redirigir($pagina, $params = array())
{
    $host = $_SERVER['HTTP_HOST'];
    $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    $query = $params ? '?' . http_build_query($params) : '';
    header("Location: http://$host$uri/$pagina$query");
    exit;
}

/* ---------- Usuario de la parte privada (ahora con sesiones, ver inc/sesion.php) ---------- */

/** Usuario autenticado en la sesión actual (o null). */
function usuario_actual()
{
    return (isset($_SESSION['usuario']) && is_string($_SESSION['usuario'])) ? $_SESSION['usuario'] : null;
}

/** Para páginas públicas: devuelve el usuario si hay sesión (o si se le ha recordado), o null. */
function usuario_opcional()
{
    return usuario_actual();
}

/** Para páginas privadas: si no hay usuario autenticado, redirige al formulario de acceso (flashdata). */
function usuario_obligatorio()
{
    $u = usuario_actual();
    if ($u === null) {
        flash_set('login_error', 'acceso');
        redirigir('login.php');
    }
    return $u;
}

/** Enlace a una página con parámetros (el usuario ya NO viaja en la URL). */
function enlace($pagina, $params = array())
{
    return $pagina . ($params ? '?' . http_build_query($params) : '');
}

/* ---------- Anuncios ---------- */

/** Id positivo recibido en la URL, o null si no es válido. */
function id_valido($texto)
{
    return (ctype_digit($texto) && strlen($texto) < 9 && (int) $texto > 0) ? (int) $texto : null;
}

/** ¿El anuncio $idAnuncio pertenece al usuario $nombreUsuario? (false si no existe o hay error) */
function anuncio_es_del_usuario($idAnuncio, $nombreUsuario)
{
    try {
        $conexion = conectar_bd();
        $stmt = $conexion->prepare(
            'SELECT 1 FROM Anuncios a INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario
             WHERE a.IdAnuncio = ? AND u.NomUsuario = ?'
        );
        $stmt->bind_param('is', $idAnuncio, $nombreUsuario);
        $stmt->execute();
        $esSuyo = $stmt->get_result()->num_rows === 1;
        $stmt->close();
        $conexion->close();
        return $esSuyo;
    } catch (mysqli_sql_exception $e) {
        error_log('Error en anuncio_es_del_usuario(): ' . $e->getMessage());
        return false;
    }
}

/* ---------- Tarifas del folleto ---------- */

function coste_paginas($paginas)
{
    $coste = 0;
    $coste += min($paginas, 4) * 2;                        // menos de 5 páginas: 2 € por página
    $coste += max(0, min($paginas, 10) - 4) * 1.8;         // de 5 a 10: 1,8 €
    $coste += max(0, $paginas - 10) * 1.6;                 // más de 10: 1,6 €
    return $coste;
}

function coste_folleto($paginas, $fotos, $color, $altaResolucion)
{
    $coste = 10 + coste_paginas($paginas);                 // 10 € de procesamiento y envío
    if ($color) {
        $coste += $fotos * 0.5;
    }
    if ($altaResolucion) {                                 // resolución > 300 dpi
        $coste += $fotos * 0.2;
    }
    return round($coste, 2);
}

function euros($importe)
{
    return number_format($importe, 2, ',', '.') . ' €';
}

/* Sesiones, cookies, flashdata y panel de últimos anuncios */
require_once __DIR__ . '/sesion.php';
iniciar_sesion();
