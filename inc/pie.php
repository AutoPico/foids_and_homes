<?php require __DIR__ . '/ultimos.php'; ?>
    <footer>
        <section>
            <h2>Pisos &amp; Inmuebles</h2>
            <ul>
                <li><a href="<?= e(enlace('404.php')) ?>">Sobre Nosotros</a></li>
                <li><a href="<?= e(enlace('404.php')) ?>">Política de Privacidad</a></li>
                <li><a href="<?= e(enlace('accesibilidad.php')) ?>">Declaración de accesibilidad</a></li>
            </ul>
        </section>
        <section>
            <p><a href="mailto:email@dominio.com"><i class="fas fa-envelope" aria-hidden="true"></i> email@dominio.com</a></p>
            <p><i class="fas fa-phone" aria-hidden="true"></i> +34 123456789</p>
        </section>
        <section>
            <p>Rodrigo Rosique Gutiérrez</p>
            <p>Hugo Carcedo Sánchez</p>
            <p>&copy; 2026 Pisos &amp; Inmuebles.</p>
        </section>
        <p class="solo-impresion">Página: https://www.pisosinmuebles.example/<?= e(basename($_SERVER['PHP_SELF'])) ?>. Todos los derechos reservados: queda prohibida la reproducción total o parcial de este contenido sin autorización.</p>
    </footer>
</body>

</html>
