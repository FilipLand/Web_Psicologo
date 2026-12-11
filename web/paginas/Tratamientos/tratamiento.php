<?php global $tratamientoActual; ?>
<section class="section-wrap treatment-detail page-section" aria-labelledby="treatment-detail-title">
    <div class="treatment-detail-grid">
        <div class="treatment-detail-copy">
            <div class="section-kicker">Un proceso adaptado a ti</div>
            <h2 id="treatment-detail-title">Empezamos por <span>escuchar</span>.</h2>
            <?php foreach ($tratamientoActual['body'] as $paragraph): ?>
                <p><?php echo htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endforeach; ?>
            <p class="small-copy">El contenido es informativo y no sustituye una valoración profesional. Si existe una urgencia o riesgo inmediato, llama al 112 o contacta con los servicios sanitarios de tu zona.</p>
            <a class="button button-dark" href="<?php echo urlPagina('formulario'); ?>">Consultar este acompañamiento <span aria-hidden="true">↗</span></a>
        </div>
        <aside class="treatment-aside treatment-<?php echo htmlspecialchars($tratamientoActual['color'], ENT_QUOTES, 'UTF-8'); ?>">
            <span class="aside-icon" aria-hidden="true">✳</span>
            <h3>No tienes que saber por dónde empezar.</h3>
            <p>En una primera conversación podemos aclarar tus dudas y ver si este espacio es adecuado para ti.</p>
            <a class="text-link" href="<?php echo urlPagina('psicologo'); ?>">Conoce cómo trabajo <span aria-hidden="true">↗</span></a>
        </aside>
    </div>
    <div class="treatment-next">
        <a class="text-link" href="<?php echo urlPagina('tratamientos'); ?>">← Volver a todos los tratamientos</a>
        <a class="text-link" href="<?php echo urlPagina('contacto'); ?>">Contacto <span aria-hidden="true">↗</span></a>
    </div>
</section>
