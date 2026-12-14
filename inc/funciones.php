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

function subir_imagen_segura($campo, $directorio, $prefijo = '')
{
    if (!isset($_FILES[$campo])) {
        return array('ok' => false, 'error' => 'Selecciona una fotografía.', 'ruta' => null);
    }

    $archivo = $_FILES[$campo];
    if (!isset($archivo['error']) || $archivo['error'] !== UPLOAD_ERR_OK) {
        $mensajes = array(
            UPLOAD_ERR_INI_SIZE => 'La fotografía supera el tamaño permitido.',
            UPLOAD_ERR_FORM_SIZE => 'La fotografía supera el tamaño permitido.',
            UPLOAD_ERR_PARTIAL => 'La fotografía se subió parcialmente.',
            UPLOAD_ERR_NO_FILE => 'No se ha seleccionado ninguna fotografía.',
            UPLOAD_ERR_NO_TMP_DIR => 'El servidor no dispone de carpeta temporal.',
            UPLOAD_ERR_CANT_WRITE => 'No se ha podido escribir la fotografía.',
            UPLOAD_ERR_EXTENSION => 'La subida fue detenida por una extensión.'
        );
        $codigo = isset($archivo['error']) ? (int) $archivo['error'] : UPLOAD_ERR_NO_FILE;
        return array(
            'ok' => false,
            'error' => isset($mensajes[$codigo]) ? $mensajes[$codigo] : 'No se ha podido subir la fotografía.',
            'ruta' => null
        );
    }

    if (!isset($archivo['tmp_name'], $archivo['size']) || !is_uploaded_file($archivo['tmp_name'])) {
        return array('ok' => false, 'error' => 'La fotografía no procede de una subida válida.', 'ruta' => null);
    }
    if ((int) $archivo['size'] > 5 * 1024 * 1024) {
        return array('ok' => false, 'error' => 'La fotografía no puede superar los 5 MB.', 'ruta' => null);
    }

    $extension = strtolower(pathinfo((string) $archivo['name'], PATHINFO_EXTENSION));
    $extensiones = array('jpg' => 'jpg', 'jpeg' => 'jpg', 'png' => 'png', 'gif' => 'gif', 'webp' => 'webp');
    if (!isset($extensiones[$extension])) {
        return array('ok' => false, 'error' => 'Solo se permiten imágenes JPG, PNG, GIF o WebP.', 'ruta' => null);
    }

    $tipo = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $archivo['tmp_name']);
    $tipos = array(
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    );
    if (!isset($tipos[$tipo]) || getimagesize($archivo['tmp_name']) === false) {
        return array('ok' => false, 'error' => 'El archivo seleccionado no contiene una imagen válida.', 'ruta' => null);
    }

    $raiz = realpath(__DIR__ . '/..');
    if ($raiz === false) {
        return array('ok' => false, 'error' => 'No se ha podido acceder al directorio de imágenes.', 'ruta' => null);
    }
    $directorioFisico = $raiz . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, trim($directorio, '/'));
    if (!is_dir($directorioFisico) && !mkdir($directorioFisico, 0755, true) && !is_dir($directorioFisico)) {
        return array('ok' => false, 'error' => 'No se ha podido crear el directorio de imágenes.', 'ruta' => null);
    }

    $prefijoSeguro = preg_replace('/[^a-zA-Z0-9_-]/', '_', $prefijo);
    $nombre = ($prefijoSeguro !== '' ? $prefijoSeguro . '_' : '') . bin2hex(random_bytes(12)) . '.' . $tipos[$tipo];
    $destinoFisico = $directorioFisico . DIRECTORY_SEPARATOR . $nombre;
    if (!move_uploaded_file($archivo['tmp_name'], $destinoFisico)) {
        return array('ok' => false, 'error' => 'No se ha podido almacenar la fotografía.', 'ruta' => null);
    }

    $rutaWeb = trim(str_replace('\\', '/', $directorio), '/') . '/' . $nombre;
    return array('ok' => true, 'error' => '', 'ruta' => $rutaWeb);
}

function borrar_archivo_seguro($ruta)
{
    if (!is_string($ruta) || $ruta === '') {
        return;
    }

    $raiz = realpath(__DIR__ . '/..');
    if ($raiz === false) {
        return;
    }
    $rutaLimpiada = str_replace('\\', '/', ltrim($ruta, '/'));
    $archivo = realpath($raiz . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rutaLimpiada));
    if ($archivo !== false
        && is_file($archivo)
        && (strpos($archivo, $raiz . DIRECTORY_SEPARATOR . 'img') === 0)
    ) {
        @unlink($archivo);
    }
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
