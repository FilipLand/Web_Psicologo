<?php
require __DIR__ . '/templates/cabezado.php';
require __DIR__ . '/templates/menu.php';
?>

<main id="contenido">
    <section class="hero section-wrap" id="inicio" aria-labelledby="hero-title">
        <div class="hero-copy">
            <p class="eyebrow"><span class="status-dot" aria-hidden="true"></span> Psicología cercana, a tu ritmo</p>
            <h1 id="hero-title">Un espacio para <span>entenderte</span> y avanzar.</h1>
            <p class="hero-intro">Acompañamiento psicológico para personas adultas que quieren comprender lo que sienten, recuperar equilibrio y encontrar nuevas formas de cuidarse.</p>
            <div class="hero-actions">
                <a class="button button-dark" href="#formulario">Pedir una primera conversación <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="#psicologo">Conoce mi forma de trabajar</a>
            </div>
            <p class="demo-note">Web de demostración: identidad, acreditaciones, ubicación y disponibilidad pendientes de confirmar.</p>
        </div>
        <div class="hero-art">
            <img src="imagenes/ilustracion-consulta.svg" alt="" width="620" height="570" fetchpriority="high">
            <div class="art-caption"><span aria-hidden="true">✳</span> Un lugar seguro para empezar</div>
        </div>
        <div class="hero-bottom" aria-label="Modalidades de atención">
            <span>Adultos</span><span aria-hidden="true">·</span><span>Presencial y online, sujeto a disponibilidad</span><span aria-hidden="true">·</span><span>Atención en español</span>
        </div>
    </section>

    <section class="intro-band" aria-label="Enfoque terapéutico">
        <p>No tienes que tenerlo todo claro para dar el primer paso.</p>
        <span aria-hidden="true">✳</span>
        <p>Empezamos por escucharte.</p>
    </section>

    <?php require __DIR__ . '/paginas/psicologo.php'; ?>

    <section class="treatments-section" id="tratamientos" aria-labelledby="treatments-title">
        <div class="section-wrap">
            <div class="section-kicker">02 <span>·</span> Acompañamiento</div>
            <div class="section-heading">
                <div>
                    <h2 id="treatments-title">¿Qué te gustaría <span>trabajar</span>?</h2>
                    <p class="lead">Cada proceso es único. Estas son algunas de las dificultades que podemos explorar juntos.</p>
                </div>
                <a class="text-link" href="#formulario">Cuéntame qué necesitas <span aria-hidden="true">↗</span></a>
            </div>
            <div class="treatment-grid">
                <?php
                require __DIR__ . '/paginas/Tratamientos/tratamiento1.php';
                require __DIR__ . '/paginas/Tratamientos/tratamiento2.php';
                require __DIR__ . '/paginas/Tratamientos/tratamiento3.php';
                require __DIR__ . '/paginas/Tratamientos/tratamiento4.php';
                require __DIR__ . '/paginas/Tratamientos/tratamiento5.php';
                require __DIR__ . '/paginas/Tratamientos/tratamiento6.php';
                ?>
            </div>
            <p class="disclaimer">La información de esta web es general y no sustituye una valoración profesional ni constituye diagnóstico o tratamiento.</p>
        </div>
    </section>

    <?php require __DIR__ . '/paginas/testimonios.php'; ?>
    <?php require __DIR__ . '/paginas/tv&prensa.php'; ?>
    <?php require __DIR__ . '/paginas/formulario.php'; ?>
    <?php require __DIR__ . '/paginas/tarifa.php'; ?>
    <?php require __DIR__ . '/paginas/blog.php'; ?>
    <?php require __DIR__ . '/paginas/contacto.php'; ?>

    <section class="section-wrap accessibility-section" id="accesibilidad" aria-labelledby="accessibility-title">
        <div class="section-kicker">09 <span>·</span> Accesibilidad</div>
        <h2 id="accessibility-title">Una web para <span>todas las personas</span>.</h2>
        <p>La maqueta se ha diseñado tomando como referencia WCAG 2.2 niveles A y AA. La conformidad debe verificarse de nuevo con el contenido, dispositivos y tecnologías de asistencia reales antes de publicar; no se declara una certificación automática.</p>
        <ul class="accessibility-list">
            <li>Navegación por teclado, enlace para saltar al contenido y foco visible.</li>
            <li>Estructura semántica, encabezados jerárquicos y regiones con nombre.</li>
            <li>Etiquetas e instrucciones asociadas a los campos del formulario.</li>
            <li>Diseño adaptable, ampliación de texto y reflujo en pantallas estrechas.</li>
            <li>Alternativas textuales según finalidad; ilustraciones decorativas con alternativa vacía.</li>
            <li>Respeto de la preferencia del sistema para reducir movimiento.</li>
        </ul>
        <p class="small-copy">El contraste se ha resuelto priorizando texto azul marino sobre fondos claros y evitando texto blanco sobre los colores pastel. Se recomienda repetir pruebas de contraste, teclado, zoom al 200 %, lector de pantalla y dispositivos reales tras cada cambio.</p>
    </section>

    <section class="legal-section section-wrap" id="aviso-legal" aria-labelledby="legal-title">
        <?php require __DIR__ . '/paginas/avisoLegal.php'; ?>
    </section>
    <section class="legal-section section-wrap" id="privacidad" aria-labelledby="privacy-title">
        <?php require __DIR__ . '/paginas/politicaPrivacidad.php'; ?>
    </section>
    <section class="legal-section section-wrap" id="cookies" aria-labelledby="cookies-title">
        <?php require __DIR__ . '/paginas/politicaCookies.php'; ?>
    </section>
</main>

<?php require __DIR__ . '/templates/piePagina.php'; ?>
