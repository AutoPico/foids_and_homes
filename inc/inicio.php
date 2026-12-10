<?php $inicio = usuario_actual() !== null ? enlace('index_log.php') : 'index.php'; ?>
<body>
    <a href="#contenido" class="skip-link">Saltar al contenido principal</a>
    <header>
        <a href="<?= e($inicio) ?>"><img src="img/LOGO.jpg" alt="logo" class="logo"></a>
        <nav aria-label="Navegación principal">
            <ul>
                <li><a href="<?= e($inicio) ?>"><i class="fas fa-home" aria-hidden="true"></i> <span>Página principal</span></a></li>
                <li><a href="<?= e(enlace('busqueda.php')) ?>"><i class="fas fa-search" aria-hidden="true"></i> <span>Búsqueda avanzada</span></a></li>
                <li><a href="<?= e(enlace('404.php')) ?>"><i class="fas fa-users" aria-hidden="true"></i> <span>Sobre nosotros</span></a></li>
            </ul>
        </nav>
<?php if (usuario_actual() !== null): ?>
        <div>
            <span>Hola, <strong><?= e(usuario_actual()) ?></strong></span>
            <a href="salir.php">Salir</a>
        </div>
<?php else: ?>
        <div>
            <a href="login.php">Iniciar sesión</a>
            <a href="registro.php">Registrarse</a>
        </div>
<?php endif; ?>
    </header>
<?php if (!empty($aviso_flash)): ?>
    <p class="aviso-flash" role="status"><?= e($aviso_flash) ?></p>
<?php endif; ?>
<?php $ultima = ultima_visita_recordada(); if ($ultima !== null): ?>
    <p class="aviso-recordado" role="status">Hola <strong><?= e(usuario_actual()) ?></strong>, su última visita fue el <?= e(date('d/m/Y', $ultima)) ?> a las <?= e(date('H:i', $ultima)) ?>.</p>
<?php endif; ?>
