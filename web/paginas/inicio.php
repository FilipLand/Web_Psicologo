<?php global $tratamientos; ?>
<!-- Portada: presentación, enlaces a los tratamientos destacados y llamada a contactar. -->
<section class="home-hero" aria-labelledby="home-title">
    <div class="section-wrap home-hero-grid">
        <div class="home-hero-copy">
            <p class="eyebrow"><span class="status-dot" aria-hidden="true"></span> Psicología cercana, a tu ritmo</p>
            <h1 id="home-title" tabindex="-1">A veces, <span>hablarlo</span> lo cambia todo.</h1>
            <p class="hero-intro">Un espacio de confianza para entender qué te pasa, cuidar de ti y explorar qué te gustaría que fuera diferente.</p>
            <div class="hero-actions">
                <a class="button button-dark" href="<?php echo urlPagina('formulario'); ?>">Hablemos <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="<?php echo urlPagina('psicologo'); ?>">Conoce mi forma de trabajar</a>
            </div>
            <p class="demo-note">Perfil de muestra. Datos profesionales y de consulta pendientes de verificar.</p>
        </div>
        <div class="home-hero-art">
            <img src="imagenes/ilustracion-consulta.svg" alt="" width="620" height="570" fetchpriority="high">
            <div class="hero-sticker"><span aria-hidden="true">✳</span> Tu proceso, tu ritmo</div>
            <div class="hero-index">01 <span>—</span> 06</div>
        </div>
    </div>
</section>

<!-- Mensaje breve que introduce el enfoque humano de la consulta. -->
<section class="home-promise" aria-label="Nuestro enfoque">
    <div class="section-wrap promise-inner">
        <span class="promise-symbol" aria-hidden="true">✳</span>
        <p>No tienes que tenerlo todo claro para dar el primer paso.</p>
        <span class="promise-note">Empezamos por escucharte.</span>
    </div>
</section>

<!-- Servicios destacados: se toman los tres primeros tratamientos del registro central. -->
<section class="home-services section-wrap" aria-labelledby="services-title">
    <div class="section-kicker">01 <span>·</span> Acompañamiento</div>
    <div class="section-heading">
        <div>
            <h2 id="services-title">Un espacio para lo que <span>estás viviendo</span>.</h2>
            <p class="lead">Cada historia es distinta. Podemos explorar juntos lo que te preocupa, sin etiquetas ni soluciones prefabricadas.</p>
        </div>
        <a class="text-link" href="<?php echo urlPagina('tratamientos'); ?>">Ver todos los tratamientos <span aria-hidden="true">↗</span></a>
    </div>
    <div class="home-service-grid">
        <!-- Las tarjetas se generan desde datos.php para mantener títulos y enlaces sincronizados. -->
        <?php foreach (array_slice($tratamientos, 0, 3, true) as $slug => $tratamiento): ?>
            <a class="home-service-card treatment-<?php echo htmlspecialchars($tratamiento['color'], ENT_QUOTES, 'UTF-8'); ?>" href="<?php echo urlPagina($slug); ?>">
                <span class="card-number"><?php echo htmlspecialchars($tratamiento['icon'], ENT_QUOTES, 'UTF-8'); ?></span>
                <h3><?php echo htmlspecialchars($tratamiento['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo htmlspecialchars($tratamiento['short'], ENT_QUOTES, 'UTF-8'); ?></p>
                <span class="card-link">Descubrir <span aria-hidden="true">↗</span></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Explicación visual y textual de la manera de trabajar en terapia. -->
<section class="home-approach">
    <div class="section-wrap approach-grid">
        <div class="approach-graphic" aria-hidden="true">
            <div class="approach-orbit orbit-one"></div>
            <div class="approach-orbit orbit-two"></div>
            <span>UN PASO<br>A LA VEZ</span>
        </div>
        <div>
            <div class="section-kicker">02 <span>·</span> Una forma de trabajar</div>
            <h2>Sin prisa. <span>Sin juicio.</span> Contigo.</h2>
            <p class="lead">La terapia no consiste en tener todas las respuestas. Es poder mirar lo que te ocurre con curiosidad y hacerlo acompañado.</p>
            <p>Construiremos un espacio confidencial, con objetivos que tengan sentido para ti y una manera de trabajar que iremos revisando juntos.</p>
            <a class="text-link" href="<?php echo urlPagina('psicologo'); ?>">Conoce el enfoque <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>

<!-- Cierre de la portada con acceso directo al formulario de contacto. -->
<section class="home-cta section-wrap">
    <div>
        <p class="eyebrow">Un primer paso, sin compromiso</p>
        <h2>¿Te gustaría <span>hablarlo</span>?</h2>
        <p>Cuéntame qué necesitas y vemos juntos si este espacio puede ser adecuado para ti.</p>
    </div>
    <a class="button button-dark" href="<?php echo urlPagina('formulario'); ?>">Contactar <span aria-hidden="true">↗</span></a>
</section>
