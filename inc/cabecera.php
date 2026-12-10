<?php
/* El mensaje flash (si lo hay) se lee y se borra ahora; después se libera la sesión (session_write_close)
 * para que otras peticiones simultáneas no se queden esperando al bloqueo del fichero de sesión.
 * $_SESSION sigue pudiéndose leer, pero a partir de aquí ya no se modifica. */
$aviso_flash = flash_pull('aviso');
session_write_close();
$estilo = estilo_actual();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Clarity+City:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/header.css" media="screen">
    <link rel="stylesheet" type="text/css" href="css/footer.css" media="screen">
    <link rel="stylesheet" type="text/css" href="css/ultimos.css" media="screen">
<?php foreach ($css as $hoja): ?>
    <link rel="stylesheet" type="text/css" href="css/<?= e($hoja) ?>.css" media="screen">
<?php endforeach; ?>
<?php if ($estilo === 'principal'): ?>
    <!-- Estilo PREDETERMINADO -->
    <link rel="stylesheet" type="text/css" href="css/principal.css" media="screen" title="Estilo principal">
    <!-- TIPOS de pagina -->
    <link rel="alternate stylesheet" type="text/css" href="css/noche.css" media="screen" title="Modo noche">
    <link rel="alternate stylesheet" type="text/css" href="css/contraste.css" media="screen" title="Alto contraste">
    <link rel="alternate stylesheet" type="text/css" href="css/principal.css" media="screen" title="Letra grande">
    <link rel="alternate stylesheet" type="text/css" href="css/grande.css" media="screen" title="Letra grande">
    <link rel="alternate stylesheet" type="text/css" href="css/contraste.css" media="screen" title="Alto contraste y letra grande">
    <link rel="alternate stylesheet" type="text/css" href="css/grande.css" media="screen" title="Alto contraste y letra grande">
<?php else: ?>
    <!-- Estilo asignado al usuario identificado (se guarda en su sesión) -->
<?php foreach (hojas_estilo()[$estilo] as $hoja): ?>
    <link rel="stylesheet" type="text/css" href="css/<?= e($hoja) ?>.css" media="screen">
<?php endforeach; ?>
<?php endif; ?>
    <!-- IMPRESION DE LA PAGINA -->
    <link rel="stylesheet" type="text/css" href="css/print.css" media="print">
<?php foreach ($js as $script): ?>
    <script src="js/<?= e($script) ?>.js"></script>
<?php endforeach; ?>
</head>
