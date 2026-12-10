    <!-- footer -->
    <footer class="footer">
        <div class="container">
            <div class="d-flex justify-content-between flex-wrap gap-3">

                <div>
                    <div class="logo">
                        <span>
                            <span class="logo-titulo">Donación Digital</span>
                            <span class="logo-subtitulo">Bienes de Primera Necesidad</span>
                        </span>
                    </div>
                    <p class="mt-3 mb-1">
                        Conectamos donantes con organizaciones verificadas para llevar bienes esenciales a familias que más lo necesitan.
                    </p>
                    <a href="mailto:contacto@donaciondigital.org">contacto@donaciondigital.org</a>
                </div>

                <div class="d-flex flex-column gap-1">
                    <a href="#">Política de Privacidad</a>
                    <a href="#">Términos y Condiciones</a>
                </div>

            </div>

            <p class="footer-copyright">
                © 2026 Plataforma Digital de Donación de Bienes de Primera Necesidad. Todos los derechos reservados.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo $raiz; ?>js/util.js"></script>
    <?php if (isset($scripts)) { foreach ($scripts as $archivo) { ?>
    <script src="<?php echo $raiz . "js/" . $archivo; ?>"></script>
    <?php } } ?>

</body>

</html>