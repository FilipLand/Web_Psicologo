<?php global $tratamientos, $tratamientoActual, $esTratamiento; ?>
<!-- La misma plantilla muestra el detalle cuando la ruta identifica un tratamiento y el catálogo en los demás casos. -->
<?php if ($esTratamiento): ?>
<!-- Detalle dinámico: los textos y el color proceden del tratamiento seleccionado en datos.php. -->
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
<?php else: ?>
<!-- Catálogo: recorre todos los tratamientos y crea una tarjeta enlazada por cada uno. -->
<section class="section-wrap treatments-section page-section" aria-labelledby="treatments-title">
    <div class="section-kicker">Áreas de acompañamiento</div>
    <div class="section-heading">
        <div>
            <h2 id="treatments-title">Cada persona, <span>un proceso distinto</span>.</h2>
            <p class="lead">Estas son algunas de las situaciones que podemos trabajar. La primera conversación sirve para entender qué necesitas.</p>
        </div>
    </div>
    <div class="treatment-grid">
        <!-- El catálogo se construye con el registro central de datos.php. -->
        <?php foreach ($tratamientos as $slug => $tratamiento): ?>
            <a class="treatment-card treatment-<?php echo htmlspecialchars($tratamiento['color'], ENT_QUOTES, 'UTF-8'); ?>" href="<?php echo urlPagina($slug); ?>">
                <span class="card-number"><?php echo htmlspecialchars($tratamiento['icon'], ENT_QUOTES, 'UTF-8'); ?></span>
                <h3><?php echo htmlspecialchars($tratamiento['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo htmlspecialchars($tratamiento['cardDescription'], ENT_QUOTES, 'UTF-8'); ?></p>
                <span class="card-link">Saber más <span aria-hidden="true">↗</span></span>
            </a>
        <?php endforeach; ?>
    </div>
    <p class="disclaimer">La información de esta web es general y no sustituye una valoración profesional ni constituye diagnóstico o tratamiento.</p>
    <div class="inline-cta">
        <p>¿No encuentras exactamente lo que buscas? Podemos hablar de tu situación.</p>
        <a class="button button-dark" href="<?php echo urlPagina('formulario'); ?>">Pedir información <span aria-hidden="true">↗</span></a>
    </div>
</section>
<?php endif; ?>
