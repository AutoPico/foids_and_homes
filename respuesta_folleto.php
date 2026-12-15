<?php
require_once 'inc/funciones.php';
require_once 'inc/validacion.php';
usuario_obligatorio();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('solicitar_folleto.php');
}

// 1. Recoger los datos
$d = array();
foreach (array('descripcion', 'nombre', 'email', 'calle', 'numcalle', 'piso', 'puerta', 'codpostal', 'telefono',
    'pais', 'localidad', 'provincia', 'color_portada', 'num_copias', 'resolucion', 'recepcion', 'color', 'precio', 'anuncio') as $campo) {
    $d[$campo] = trim(post($campo));
}

// 2. Validar (las mismas reglas que con JavaScript)
$errores = array();
if (!escrito($d['nombre'])) $errores['Nombre completo'] = 'El nombre es obligatorio.';
if (mb_strlen($d['nombre'], 'UTF-8') > 200) $errores['Nombre completo'] = 'El nombre no puede superar los 200 caracteres.';
if (strlen($d['email']) > 254 || filter_var($d['email'], FILTER_VALIDATE_EMAIL) === false) $errores['Correo electrónico'] = 'Escribe un correo válido (nombre.apellido@dominio.com).';
if (!escrito($d['calle'])) $errores['Calle'] = 'La calle es obligatoria.';
if (!ctype_digit($d['numcalle']) || strlen($d['numcalle']) > 6 || (int) $d['numcalle'] < 1) $errores['Número'] = 'Escribe un número entero mayor que 0.';
if (!escrito($d['piso'])) $errores['Piso'] = 'El piso es obligatorio.';
if (!escrito($d['puerta'])) $errores['Puerta'] = 'La puerta es obligatoria.';
if (mb_strlen($d['telefono'], 'UTF-8') > 20) $errores['Teléfono'] = 'El teléfono no puede superar los 20 caracteres.';
if (strlen($d['codpostal']) !== 5 || !ctype_digit($d['codpostal'])) $errores['Código postal'] = 'Debe tener 5 dígitos (por ejemplo, 03110).';
if (!ctype_digit($d['num_copias']) || strlen($d['num_copias']) > 6 || (int) $d['num_copias'] < 1) $errores['Número de copias'] = 'Escribe un número entero mayor que 0.';
if ($d['recepcion'] !== '') {   // opcional: dd/mm/aaaa y que exista en el calendario
    $f = explode('/', $d['recepcion']);
    if (count($f) !== 3 || !ctype_digit($f[0]) || !ctype_digit($f[1]) || !ctype_digit($f[2]) || strlen($f[2]) !== 4 || !checkdate((int) $f[1], (int) $f[0], (int) $f[2])) {
        $errores['Fecha de recepción'] = 'Escribe una fecha real con el formato dd/mm/aaaa.';
    }
}
if ($d['color'] !== '1' && $d['color'] !== '2') $errores['Impresión a color'] = 'Selecciona si la impresión es a color o en blanco y negro.';
if ($d['precio'] !== '1' && $d['precio'] !== '2') $errores['Impresión del precio'] = 'Selecciona si se imprime el precio o no.';
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $d['color_portada'])) $errores['Color de la portada'] = 'El color no es válido.';
if (!in_array($d['resolucion'], array('150', '300', '450', '600', '750', '900'), true)) $errores['Resolución'] = 'La resolución no es válida.';
if ($d['pais'] !== 'españa') $errores['País'] = 'El país no es válido.';
if ($d['localidad'] !== 'alicante') $errores['Localidad'] = 'La localidad no es válida.';
if ($d['provincia'] !== 'alicante') $errores['Provincia'] = 'La provincia no es válida.';
$direccion = $d['calle'] . ', Nº ' . $d['numcalle'] . ', ' . $d['piso'] . $d['puerta'] . ', ' . $d['codpostal'] . ' ' . $d['localidad'] . ', ' . $d['provincia'] . ', ' . $d['pais'];
if (mb_strlen($direccion, 'UTF-8') > 255) $errores['Dirección'] = 'La dirección no puede superar los 255 caracteres.';

if (!$errores) {
    $idAnuncio = validar_entero_formulario($d['anuncio'], 1, 2147483647);
    if ($idAnuncio === null) {
        $errores['Anuncio'] = 'El anuncio no es válido.';
    } else {
        try {
            $conexion = conectar_bd();
            $usuario = usuario_actual();
            $stmt = $conexion->prepare(
                'SELECT a.IdAnuncio, COUNT(f.IdFoto) AS Fotos
                 FROM Anuncios a INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario
                 LEFT JOIN Fotos f ON f.Anuncio = a.IdAnuncio
                 WHERE a.IdAnuncio = ? AND u.NomUsuario = ?
                 GROUP BY a.IdAnuncio'
            );
            $stmt->bind_param('is', $idAnuncio, $usuario);
            $stmt->execute();
            $anuncio = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$anuncio) {
                $errores['Anuncio'] = 'El anuncio no pertenece a tu cuenta.';
            } else {
                $fotos = (int) $anuncio['Fotos'];
                $paginas = max(1, (int) ceil($fotos / FOTOS_POR_PAGINA));
            }
            $conexion->close();
        } catch (mysqli_sql_exception $e) {
            error_log('Error al calcular folleto: ' . $e->getMessage());
            $errores['Base de datos'] = 'No se ha podido calcular la solicitud.';
        }
    }
}

if (!$errores) {
    $copias = (int) $d['num_copias'];
    $esColor = $d['color'] === '1';
    $dpi = (int) $d['resolucion'];
    $unitario = coste_folleto($paginas, $fotos, $esColor, $dpi > 300);
    $total = round($unitario * $copias, 2);
    try {
        $conexion = conectar_bd();
        $fechaRecepcion = '';
        if ($d['recepcion'] !== '') {
            $partes = explode('/', $d['recepcion']);
            $fechaRecepcion = $partes[2] . '-' . $partes[1] . '-' . $partes[0];
        } else {
            $fechaRecepcion = date('Y-m-d');
        }
        $stmt = $conexion->prepare(
            'INSERT INTO Solicitudes
             (Anuncio, Texto, Nombre, Email, Direccion, Telefono, Color, Copias, Resolucion, Fecha, IColor, IPrecio, Coste)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $iColor = $esColor ? 1 : 0;
        $iPrecio = $d['precio'] === '1' ? 1 : 0;
        $texto = $d['descripcion'];
        $stmt->bind_param(
            'issssssiisiid',
            $idAnuncio, $texto, $d['nombre'], $d['email'], $direccion, $d['telefono'], $d['color_portada'],
            $copias, $dpi, $fechaRecepcion, $iColor, $iPrecio, $total
        );
        $stmt->execute();
        $stmt->close();
        $conexion->close();
    } catch (mysqli_sql_exception $e) {
        error_log('Error al insertar solicitud: ' . $e->getMessage());
        $errores['Base de datos'] = 'No se ha podido registrar la solicitud.';
    }
}

if ($errores) {
    http_response_code(422);
}

$title = $errores ? 'Error en la solicitud de folleto' : 'Solicitud de folleto registrada';
$css = array('respuesta_folleto', 'errores');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
<?php if ($errores): ?>
      <div>
        <h1>No se ha podido procesar la solicitud</h1>
        <p>Revisa los siguientes campos del formulario:</p>
      </div>
      <section role="alert">
        <h2>Campos erróneos</h2>
        <ul>
<?php foreach ($errores as $campo => $mensaje): ?>
          <li><strong><?= e($campo) ?>:</strong> <span class="mensaje-error"><?= e($mensaje) ?></span></li>
<?php endforeach; ?>
        </ul>
      </section>
<?php else: ?>
      <div>
        <h1>Solicitud procesada con éxito</h1>
        <p>Gracias por confiar en nosotros. Hemos registrado tu encargo de impresión correctamente y nos pondremos con ello cuanto antes.</p>
      </div>
      <section>
        <h2>Resumen de tu pedido</h2>
        <ul>
          <li><strong>Nombre:</strong> <?= e($d['nombre']) ?></li>
          <li><strong>Correo electrónico:</strong> <?= e($d['email']) ?></li>
          <li><strong>Dirección de envío:</strong> <?= e($d['calle']) ?>, Nº<?= e($d['numcalle']) ?>, <?= e($d['piso']) ?><?= e($d['puerta']) ?>, <?= e($d['codpostal']) ?> Alicante (Alicante), España</li>
<?php if ($d['telefono'] !== ''): ?>
          <li><strong>Teléfono:</strong> <?= e($d['telefono']) ?></li>
<?php endif; ?>
          <li><strong>Copias solicitadas:</strong> <?= e($copias) ?></li>
          <li><strong>Color de portada:</strong> <span class="color-folleto" style="background-color: <?= e($d['color_portada']) ?>" role="img" aria-label="Color seleccionado: <?= e($d['color_portada']) ?>"></span></li>
          <li><strong>Impresión:</strong> <?= $esColor ? 'A color' : 'En blanco y negro' ?>, fotografías a <?= e($dpi) ?> dpi</li>
          <li><strong>Impresión del precio:</strong> <?= $d['precio'] === '1' ? 'Sí' : 'No' ?></li>
<?php if ($d['recepcion'] !== ''): ?>
          <li><strong>Fecha de recepción:</strong> <?= e($d['recepcion']) ?></li>
<?php endif; ?>
<?php if ($d['descripcion'] !== ''): ?>
          <li><strong>Texto adicional:</strong> <?= nl2br(e($d['descripcion'])) ?></li>
<?php endif; ?>
        </ul>
        <p>El coste se ha calculado según <?= e($paginas) ?> páginas y <?= e($fotos) ?> fotos del anuncio seleccionado.</p>
        <div class="precio">
          <h3>Coste de cada copia:</h3>
          <p><strong><?= e(euros($unitario)) ?></strong></p>
        </div>
        <div class="precio">
          <h3>Coste final (<?= e($copias) ?> <?= $copias === 1 ? 'copia' : 'copias' ?>):</h3>
          <p><strong><?= e(euros($total)) ?></strong></p>
        </div>
      </section>
<?php endif; ?>
      <a class="boton" href="<?= e(enlace('solicitar_folleto.php')) ?>">Volver al formulario</a>
    </main>
<?php require_once 'inc/pie.php'; ?>
