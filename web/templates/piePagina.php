<footer class="site-footer">
    <!-- Enlaces legales y preferencias disponibles desde cualquier página del sitio. -->
    <div class="footer-main section-wrap">
        <a class="brand footer-brand" href="<?php echo urlPagina('inicio'); ?>" aria-label="Álvaro Martín, volver al inicio">
            <img src="imagenes/marca-consulta.svg" alt="" width="44" height="44">
            <span>alvaro<span class="brand-dot">.</span><small>PSICOLOGÍA</small></span>
        </a>
        <p>Un espacio para escucharte, comprender lo que ocurre y avanzar a tu ritmo.</p>
        <nav aria-label="Enlaces legales">
            <a href="<?php echo urlPagina('aviso-legal'); ?>">Aviso legal</a>
            <a href="<?php echo urlPagina('privacidad'); ?>">Política de privacidad</a>
            <a href="<?php echo urlPagina('cookies'); ?>">Política de cookies</a>
            <a href="<?php echo urlPagina('cookies'); ?>" class="footer-cookie-button" data-cookie-settings>Preferencias de cookies</a>
            <a href="<?php echo urlPagina('accesibilidad'); ?>">Accesibilidad</a>
        </nav>
    </div>
    <div class="footer-bottom">
        <div class="section-wrap footer-bottom-inner">
            <span>© <span id="current-year">2026</span> Álvaro Martín · Psicología</span>
            <span>Maqueta de demostración · datos y condiciones pendientes de verificación</span>
        </div>
    </div>
</footer>

<!-- Dialogo modal reutilizable para aceptar, rechazar o cambiar las preferencias de cookies. -->
<!-- El panel permanece oculto hasta la primera visita o hasta que se soliciten de nuevo las preferencias. -->
<section class="cookie-banner" id="cookie-banner" role="dialog" aria-modal="true" aria-labelledby="cookie-title" aria-describedby="cookie-description" hidden>
    <div class="cookie-copy">
        <p class="eyebrow">Tu privacidad importa</p>
        <h2 id="cookie-title">¿Aceptas las cookies?</h2>
        <p id="cookie-description">Esta maqueta no utiliza cookies de análisis ni publicidad. Guardamos tu elección en este dispositivo para recordar si aceptas o rechazas cookies opcionales. Puedes cambiarla cuando quieras.</p>
        <a href="<?php echo urlPagina('cookies'); ?>">Lee la política de cookies</a>
    </div>
    <div class="cookie-actions">
        <button class="button button-dark" type="button" data-cookie-choice="accept">Aceptar opcionales</button>
        <button class="button button-outline" type="button" data-cookie-choice="reject">Rechazar opcionales</button>
        <button class="cookie-dismiss" type="button" data-cookie-dismiss>Cerrar aviso por ahora</button>
    </div>
</section>

<noscript><p class="noscript-note">JavaScript está desactivado. Puedes navegar por los enlaces y consultar toda la información; las preferencias de cookies y el envío del formulario de demostración requieren JavaScript.</p></noscript>
</body>
</html>