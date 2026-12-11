<?php global $articuloActual; ?>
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
