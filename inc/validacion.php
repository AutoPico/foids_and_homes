<?php
declare(strict_types=1);

function validar_usuario_formulario($valor)
{
    return preg_match('/^[A-Za-z][A-Za-z0-9]{2,14}$/', $valor) === 1;
}

function validar_clave_formulario($valor)
{
    return strlen($valor) >= 6
        && strlen($valor) <= 15
        && preg_match('/^[A-Za-z0-9_-]+$/', $valor) === 1
        && preg_match('/[A-Z]/', $valor) === 1
        && preg_match('/[a-z]/', $valor) === 1
        && preg_match('/[0-9]/', $valor) === 1;
}

function requisitos_clave_formulario()
{
    return 'Debe tener entre 6 y 15 caracteres y contener solo letras inglesas, números, guion o guion bajo, con al menos una mayúscula, una minúscula y un número.';
}

function validar_email_formulario($valor)
{
    if ($valor === '' || strlen($valor) > 254 || filter_var($valor, FILTER_VALIDATE_EMAIL) === false) {
        return false;
    }
    $partes = explode('@', $valor);
    if (count($partes) !== 2) {
        return false;
    }
    $local = $partes[0];
    $dominio = $partes[1];
    if ($local === '' || strlen($local) > 64
        || preg_match('/^\.|\.$|\.\./', $local) === 1
        || preg_match('/^[A-Za-z0-9!#$%&\'*+\-\/=?^_`{|}~.]+$/', $local) !== 1) {
        return false;
    }
    if ($dominio === '' || strlen($dominio) > 255) {
        return false;
    }
    $subdominios = explode('.', $dominio);
    foreach ($subdominios as $subdominio) {
        if ($subdominio === '' || strlen($subdominio) > 63
            || preg_match('/^[A-Za-z0-9-]+$/', $subdominio) !== 1
            || $subdominio[0] === '-' || substr($subdominio, -1) === '-') {
            return false;
        }
    }
    return true;
}

function validar_fecha_formulario($valor)
{
    if (!preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $valor)) {
        return null;
    }
    $partes = explode('/', $valor);
    $dia = (int) $partes[0];
    $mes = (int) $partes[1];
    $anyo = (int) $partes[2];
    if (!checkdate($mes, $dia, $anyo)) {
        return null;
    }
    $fecha = DateTime::createFromFormat('!Y-m-d', sprintf('%04d-%02d-%02d', $anyo, $mes, $dia));
    if (!$fecha) {
        return null;
    }
    $hoy = new DateTimeImmutable('today');
    $nacimiento = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha->format('Y-m-d'));
    if (!$nacimiento) {
        return null;
    }
    $mayoria = $nacimiento->modify('+18 years');
    if ($mayoria === false || $mayoria > $hoy) {
        return null;
    }
    return $fecha->format('Y-m-d');
}

function validar_entero_formulario($valor, $min, $max)
{
    if (!preg_match('/^-?\d+$/', $valor)) {
        return null;
    }
    $numero = filter_var($valor, FILTER_VALIDATE_INT);
    if ($numero === false || $numero < $min || $numero > $max) {
        return null;
    }
    return $numero;
}

function validar_decimal_formulario($valor, $min, $max)
{
    $valor = str_replace(',', '.', trim($valor));
    if (!preg_match('/^-?(?:\d+(?:\.\d*)?|\.\d+)$/', $valor)) {
        return null;
    }
    $numero = filter_var($valor, FILTER_VALIDATE_FLOAT);
    if ($numero === false || $numero < $min || $numero > $max) {
        return null;
    }
    return $numero;
}

function validar_texto_alternativo($valor)
{
    $valor = trim($valor);
    return mb_strlen($valor, 'UTF-8') >= 10
        && preg_match('/^(texto|imagen|foto)(?:\s|$)/iu', $valor) !== 1;
}
