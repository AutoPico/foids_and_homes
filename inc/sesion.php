<?php
/* Sesiones, cookies ("Recordarme" y "Últimos anuncios visitados"), flashdata y utilidades de la parte privada.
 * Se incluye desde inc/funciones.php, que a su vez es lo primero que cargan todas las páginas,
 * así que session_start() y las cookies se envían siempre antes de cualquier salida. */

require_once __DIR__ . '/db.php';

const COOKIE_RECORDAR = 'recordarme';
const COOKIE_ULTIMOS = 'ultimos_anuncios';
const DIAS_RECORDAR = 90;
const DIAS_ULTIMOS = 7;
const MAX_ULTIMOS = 4;
const RUTA_TOKENS = __DIR__ . '/../data/tokens.php';

/* ---------- Cookies (siempre HttpOnly: JavaScript no puede leerlas) ---------- */

function es_https()
{
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}

function ruta_cookies()
{
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['PHP_SELF'])), '/');
    return $dir . '/';
}

function enviar_cookie($nombre, $valor, $expira)
{
    setcookie($nombre, $valor, array(
        'expires'  => $expira,
        'path'     => ruta_cookies(),
        'secure'   => es_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ));
}

function borrar_cookie($nombre)
{
    enviar_cookie($nombre, '', time() - 42000);
    unset($_COOKIE[$nombre]);
}

/* ---------- Consulta a la tabla Usuarios en MariaDB/MySQL ---------- */

/** Busca un usuario por nombre en la tabla Usuarios (con su estilo si existe). */
function buscar_usuario_bd($nombreUsuario)
{
    global $mysqli;

    $sql = "SELECT u.IdUsuario, u.NomUsuario, u.Clave, u.Foto, u.Estilo, e.Nombre AS NombreEstilo, e.Fichero AS FicheroEstilo
            FROM Usuarios u
            LEFT JOIN Estilos e ON u.Estilo = e.IdEstilo
            WHERE u.NomUsuario = ?
            LIMIT 1";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('s', $nombreUsuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $fila = $resultado->fetch_assoc();
    $stmt->close();

    return $fila ?: null;
}

/** Verifica la contraseña introducida contra el campo Clave de la BD. */
function verificar_clave_usuario($claveIntroducida, $claveBd)
{
    if (!is_string($claveBd) || $claveBd === '') {
        return false;
    }
    $info = password_get_info($claveBd);
    if (!empty($info['algo'])) {
        return password_verify($claveIntroducida, $claveBd);
    }
    return hash_equals($claveBd, $claveIntroducida);
}

/* ---------- Sesión ---------- */

function iniciar_sesion()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params(array(
        'lifetime' => 0,
        'path'     => ruta_cookies(),
        'secure'   => es_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ));
    session_start();

    if (isset($_SESSION['usuario']) && is_string($_SESSION['usuario'])) {
        try {
            $fila = buscar_usuario_bd($_SESSION['usuario']);
            if ($fila === null) {
                $_SESSION = array();
            } else {
                $_SESSION['id_usuario'] = (int) $fila['IdUsuario'];
                if (isset($fila['NombreEstilo']) && is_string($fila['NombreEstilo'])) {
                    $_SESSION['estilo'] = $fila['NombreEstilo'];
                }
            }
        } catch (mysqli_sql_exception $e) {
            error_log('Error comprobando sesión en BD: ' . $e->getMessage());
        }
    }

    if (usuario_actual() === null) {
        recuperar_sesion_desde_cookie();
    }
}

function estilo_actual()
{
    $estilo = isset($_SESSION['estilo']) ? $_SESSION['estilo'] : 'principal';
    return isset(hojas_estilo()[$estilo]) ? $estilo : 'principal';
}

function hojas_estilo()
{
    return array(
        'principal'        => array('principal'),
        'noche'            => array('noche'),
        'contraste'        => array('contraste'),
        'grande'           => array('principal', 'grande'),
        'contraste_grande' => array('contraste', 'grande'),
    );
}

/** Marca la sesión como autenticada y carga datos/estilo desde la BD. */
function abrir_sesion_usuario($usuario)
{
    $fila = buscar_usuario_bd($usuario);
    if ($fila === null) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['usuario'] = $fila['NomUsuario'];
    $_SESSION['id_usuario'] = (int) $fila['IdUsuario'];
    $_SESSION['estilo'] = (!empty($fila['NombreEstilo']) && isset(hojas_estilo()[$fila['NombreEstilo']]))
        ? $fila['NombreEstilo']
        : 'principal';

    return true;
}

/** Login con nombre y contraseña correctos (con o sin "Recordarme en este equipo"). */
function autenticar_usuario($usuario, $recordar)
{
    if (!abrir_sesion_usuario($usuario)) {
        return false;
    }
    unset($_SESSION['recordado']);
    if ($recordar) {
        crear_recordatorio($usuario);
    }
    return true;
}

function cerrar_sesion()
{
    if (isset($_COOKIE[COOKIE_RECORDAR]) && is_string($_COOKIE[COOKIE_RECORDAR])) {
        $hash = hash('sha256', $_COOKIE[COOKIE_RECORDAR]);
        tokens_actualizar(function (&$tokens) use ($hash) {
            unset($tokens[$hash]);
        });
    }
    borrar_cookie(COOKIE_RECORDAR);
    borrar_cookie(COOKIE_ULTIMOS);

    $_SESSION = array();
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', array(
            'expires' => time() - 42000, 'path' => $p['path'], 'domain' => $p['domain'],
            'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => 'Lax',
        ));
    }
    session_destroy();
    session_start();
    session_regenerate_id(true);
}

/* ---------- Flashdata ---------- */

function flash_set($clave, $valor)
{
    $_SESSION['_flash'][$clave] = $valor;
}

function flash_pull($clave, $porDefecto = null)
{
    if (isset($_SESSION['_flash']) && array_key_exists($clave, $_SESSION['_flash'])) {
        $valor = $_SESSION['_flash'][$clave];
        unset($_SESSION['_flash'][$clave]);
        if (!$_SESSION['_flash']) {
            unset($_SESSION['_flash']);
        }
        return $valor;
    }
    return $porDefecto;
}

/* ---------- "Recordarme en este equipo" ---------- */

function tokens_actualizar(callable $callback)
{
    $dir = dirname(RUTA_TOKENS);
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        return false;
    }
    $fp = @fopen(RUTA_TOKENS, 'c+');
    if ($fp === false) {
        return false;
    }
    flock($fp, LOCK_EX);
    $contenido = stream_get_contents($fp);
    $tokens = array();
    $pos = strpos($contenido, "\n");
    if ($pos !== false) {
        $leido = json_decode(substr($contenido, $pos + 1), true);
        if (is_array($leido)) {
            $tokens = $leido;
        }
    }
    $ahora = time();
    foreach ($tokens as $hash => $registro) {
        if (!isset($registro['expira']) || $registro['expira'] <= $ahora) {
            unset($tokens[$hash]);
        }
    }
    $resultado = $callback($tokens);
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, "<?php exit; ?>\n" . json_encode($tokens));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $resultado;
}

function crear_recordatorio($usuario)
{
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);
    $ahora = time();
    $expira = $ahora + DIAS_RECORDAR * 24 * 60 * 60;
    $anterior = (isset($_COOKIE[COOKIE_RECORDAR]) && is_string($_COOKIE[COOKIE_RECORDAR])) ? hash('sha256', $_COOKIE[COOKIE_RECORDAR]) : null;

    $guardado = tokens_actualizar(function (&$tokens) use ($hash, $anterior, $usuario, $ahora, $expira) {
        if ($anterior !== null) {
            unset($tokens[$anterior]);
        }
        $tokens[$hash] = array('usuario' => $usuario, 'expira' => $expira, 'ultima_visita' => $ahora);
        return true;
    });
    if ($guardado === true) {
        enviar_cookie(COOKIE_RECORDAR, $token, $expira);
    }
}

function recuperar_sesion_desde_cookie()
{
    if (!isset($_COOKIE[COOKIE_RECORDAR]) || !is_string($_COOKIE[COOKIE_RECORDAR])) {
        return;
    }
    $token = $_COOKIE[COOKIE_RECORDAR];
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        borrar_cookie(COOKIE_RECORDAR);
        return;
    }
    $hash = hash('sha256', $token);
    $ahora = time();

    $previo = tokens_actualizar(function (&$tokens) use ($hash, $ahora) {
        if (!isset($tokens[$hash])) {
            return null;
        }
        $registro = $tokens[$hash];
        $usuario = isset($registro['usuario']) && is_string($registro['usuario']) ? $registro['usuario'] : '';
        if ($usuario === '' || buscar_usuario_bd($usuario) === null) {
            unset($tokens[$hash]);
            return null;
        }
        $tokens[$hash]['ultima_visita'] = $ahora;
        return array('usuario' => $usuario, 'ultima' => (int) $tokens[$hash]['ultima_visita']);
    });

    if ($previo === false || $previo === null) {
        if ($previo === null) {
            borrar_cookie(COOKIE_RECORDAR);
        }
        return;
    }
    abrir_sesion_usuario($previo['usuario']);
    $_SESSION['recordado'] = $previo['ultima'];
}

function ultima_visita_recordada()
{
    return (usuario_actual() !== null && isset($_SESSION['recordado'])) ? (int) $_SESSION['recordado'] : null;
}

/* ---------- Saludo según la hora ---------- */

function saludo($usuario)
{
    $hora = (int) date('G');
    if ($hora >= 6 && $hora < 12) {
        $saludo = 'Buenos días';
    } elseif ($hora >= 12 && $hora < 16) {
        $saludo = 'Hola';
    } elseif ($hora >= 16 && $hora < 20) {
        $saludo = 'Buenas tardes';
    } else {
        $saludo = 'Buenas noches';
    }
    return $saludo . ', ' . $usuario . '.';
}

/* ---------- Últimos anuncios visitados ---------- */

function ultimos_leer_cookie()
{
    $vacio = array('u' => null, 'ids' => array());
    if (!isset($_COOKIE[COOKIE_ULTIMOS]) || !is_string($_COOKIE[COOKIE_ULTIMOS])) {
        return $vacio;
    }
    $datos = json_decode($_COOKIE[COOKIE_ULTIMOS], true);
    if (!is_array($datos) || !isset($datos['ids']) || !is_array($datos['ids'])) {
        return $vacio;
    }
    $ids = array();
    foreach ($datos['ids'] as $id) {
        if (is_int($id) && $id > 0 && $id < 100000000 && !in_array($id, $ids, true)) {
            $ids[] = $id;
        }
    }
    $propietario = (isset($datos['u']) && is_string($datos['u'])) ? $datos['u'] : null;
    return array('u' => $propietario, 'ids' => array_slice($ids, -MAX_ULTIMOS));
}

function registrar_visita_anuncio($id)
{
    $usuario = usuario_actual();
    $actual = ultimos_leer_cookie();
    $ids = ($actual['u'] === $usuario) ? $actual['ids'] : array();
    $ids = array_values(array_filter($ids, function ($x) use ($id) {
        return $x !== $id;
    }));
    $ids[] = $id;
    $ids = array_slice($ids, -MAX_ULTIMOS);
    $valor = json_encode(array('u' => $usuario, 'ids' => $ids));
    enviar_cookie(COOKIE_ULTIMOS, $valor, time() + DIAS_ULTIMOS * 24 * 60 * 60);
    $_COOKIE[COOKIE_ULTIMOS] = $valor;
}

function ultimos_anuncios()
{
    $datos = ultimos_leer_cookie();
    if (usuario_actual() !== null && $datos['u'] !== usuario_actual()) {
        return array();
    }
    if (empty($datos['ids'])) {
        return array();
    }

    $ids = array_values(array_unique(array_map('intval', $datos['ids'])));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $tipos = str_repeat('i', count($ids));

    $mysqliLocal = null;

    try {
        // Conexión propia: la global ($mysqli) puede haber sido cerrada ya por la página
        $mysqliLocal = conectar_bd();

        $sql = "SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio,
                       a.Ciudad, p.NomPais
                FROM Anuncios a
                INNER JOIN Paises p ON a.Pais = p.IdPais
                WHERE a.IdAnuncio IN ($placeholders)";

        $stmt = $mysqliLocal->prepare($sql);
        $stmt->bind_param($tipos, ...$ids);
        $stmt->execute();
        $res = $stmt->get_result();

        $porId = array();
        while ($fila = $res->fetch_assoc()) {
            $porId[(int) $fila['IdAnuncio']] = array(
                'titulo'   => $fila['Titulo'],
                'foto'     => $fila['FPrincipal'],
                'foto_alt' => $fila['Alternativo'],
                'ciudad'   => $fila['Ciudad'],
                'pais'     => $fila['NomPais'],
                'precio'   => $fila['Precio'] . ' €',
            );
        }
        $res->close();
        $stmt->close();

        $lista = array();
        foreach ($datos['ids'] as $id) {
            $idInt = (int) $id;
            if (isset($porId[$idInt])) {
                $lista[$idInt] = $porId[$idInt];
            }
        }
        return $lista;
    } catch (Throwable $e) {
        error_log('Error en ultimos_anuncios(): ' . $e->getMessage());
        return array();
    } finally {
        if ($mysqliLocal instanceof mysqli) {
            $mysqliLocal->close();
        }
    }
}