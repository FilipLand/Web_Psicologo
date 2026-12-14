<?php global $articuloActual, $esArticulo; ?>
<!-- Reutiliza una plantilla para el índice del blog y para sus artículos individuales. -->
<?php if ($esArticulo): ?>
<!-- Vista de detalle: lee título, categoría e introducción desde el artículo seleccionado. -->
<article class="section-wrap article-page page-section">
    <div class="article-reading">
        <p class="blog-category"><?php echo htmlspecialchars($articuloActual['category'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p class="article-lead"><?php echo htmlspecialchars($articuloActual['intro'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php foreach ($articuloActual['body'] as $paragraph): ?>
            <p><?php echo htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endforeach; ?>
        <p class="small-copy">Contenido divulgativo. No es una evaluación ni un consejo clínico individualizado.</p>
        <a class="text-link" href="<?php echo urlPagina('blog'); ?>">← Volver al blog</a>
    </div>
</article>
<?php else: ?>
<!-- Vista del índice: contiene enlaces fijos a las tres rutas de artículos disponibles. -->
<section class="section-wrap blog-section" id="blog" aria-labelledby="blog-title">
    <div class="section-kicker">07 <span>·</span> Ideas para cuidar de ti</div>
    <div class="section-heading">
        <div>
            <h2 id="blog-title">Notas para <span>reflexionar</span>.</h2>
            <p class="lead">Lecturas breves, con información general y sin sustituir el acompañamiento profesional.</p>
        </div>
    </div>
    <div class="blog-grid">
        <article class="blog-card">
            <p class="blog-category">ANSIEDAD · 4 MIN</p>
            <h3><a href="<?php echo urlPagina('articulo-ansiedad'); ?>">Cuando la mente no para: empezar por observar</a></h3>
            <p>Una pausa breve puede ayudarte a notar qué ocurre en el cuerpo y qué necesitas ahora, sin exigirte resolverlo todo.</p>
        </article>
        <article class="blog-card">
            <p class="blog-category">AUTOCUIDADO · 3 MIN</p>
            <h3><a href="<?php echo urlPagina('articulo-limites'); ?>">Poner límites también es cuidar el vínculo</a></h3>
            <p>Decir lo que necesitas puede ser difícil. La claridad y el respeto pueden convivir en una misma conversación.</p>
        </article>
        <article class="blog-card">
            <p class="blog-category">DEPORTE · 5 MIN</p>
            <h3><a href="<?php echo urlPagina('articulo-deporte'); ?>">Rendimiento y bienestar pueden ir de la mano</a></h3>
            <p>Descansar, recuperarse y disfrutar también forman parte de una relación sostenible con el deporte.</p>
        </article>
    </div>
</section>
<?php endif; ?>