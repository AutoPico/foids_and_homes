<?php
/* Salir (cerrar sesión): destruye la sesión y borra las cookies de "Recordarme" y "Últimos anuncios visitados". */
require_once 'inc/funciones.php';

cerrar_sesion();
flash_set('aviso', 'Has cerrado la sesión correctamente.');
redirigir('index.php');
