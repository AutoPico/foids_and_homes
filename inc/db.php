<?php
declare(strict_types=1);

// Hace que mysqli lance excepciones (mysqli_sql_exception) ante errores
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/**
 * Abre una conexión NUEVA con la base de datos usando los datos de inc/config.ini.
 * Todas las páginas deben conectarse con esta función: así los datos de conexión
 * están en un único sitio. Lanza mysqli_sql_exception si no se puede conectar.
 */
function conectar_bd(): mysqli
{
    $config = parse_ini_file(__DIR__ . '/config.ini', true);
    if ($config === false || !isset($config['database'])) {
        throw new mysqli_sql_exception('No se pudo leer inc/config.ini');
    }
    $db = $config['database'];

    $conexion = new mysqli(
        $db['host'] ?? 'localhost',
        $db['user'] ?? '',
        $db['pass'] ?? '',
        $db['dbname'] ?? ''
    );
    $conexion->set_charset($db['charset'] ?? 'utf8mb4');
    return $conexion;
}

// Conexión global ($mysqli) para las páginas que la usan directamente
try {
    $mysqli = conectar_bd();
} catch (mysqli_sql_exception $e) {
    error_log('Error conectando a MariaDB/MySQL: ' . $e->getMessage());
    die('No se ha podido conectar con la base de datos.');
}
