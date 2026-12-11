<?php global $tratamientos; ?>
<section class="section-wrap treatments-section page-section" aria-labelledby="treatments-title">
    <div class="section-kicker">Áreas de acompañamiento</div>
    <div class="section-heading">
        <div>
            <h2 id="treatments-title">Cada persona, <span>un proceso distinto</span>.</h2>
            <p class="lead">Estas son algunas de las situaciones que podemos trabajar. La primera conversación sirve para entender qué necesitas.</p>
        </div>
    </div>
    <div class="treatment-grid">
        <?php foreach ($tratamientos as $slug => $tratamiento): ?>
            <a class="treatment-card treatment-<?php echo htmlspecialchars($tratamiento['color'], ENT_QUOTES, 'UTF-8'); ?>" href="<?php echo urlPagina($slug); ?>">
                <span class="card-number"><?php echo htmlspecialchars($tratamiento['icon'], ENT_QUOTES, 'UTF-8'); ?></span>
                <h3><?php echo htmlspecialchars($tratamiento['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo htmlspecialchars($tratamiento['short'], ENT_QUOTES, 'UTF-8'); ?></p>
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
