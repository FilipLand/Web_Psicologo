<?php
require __DIR__ . '/datos.php';

// Solo se aceptan rutas definidas en los datos del sitio; una ruta desconocida muestra el 404.
$paginaActual = isset($_GET['pagina']) && is_string($_GET['pagina']) ? $_GET['pagina'] : 'inicio';
$esTratamiento = isset($tratamientos[$paginaActual]);
$esArticulo = isset($articulos[$paginaActual]);

// Cada tipo de contenido usa una plantilla compartida y recibe sus datos en el ámbito global.
if ($esTratamiento) {
    $tratamientoActual = $tratamientos[$paginaActual];
    $datosPagina = [
        'title' => $tratamientoActual['title'],
        'description' => $tratamientoActual['intro'],
        'eyebrow' => 'Tratamientos',
    ];
    $archivoPagina = 'tratamientos.php';
} elseif ($esArticulo) {
    $articuloActual = $articulos[$paginaActual];
    $datosPagina = [
        'title' => $articuloActual['title'],
        'description' => $articuloActual['intro'],
        'eyebrow' => 'Blog · ' . $articuloActual['category'],
    ];
    $archivoPagina = 'blog.php';
} elseif (isset($paginas[$paginaActual])) {
    $datosPagina = $paginas[$paginaActual];
    $archivoPagina = $datosPagina['file'];
} else {
    http_response_code(404);
    $paginaActual = 'no-encontrada';
    $datosPagina = [
        'title' => 'No encontramos esa página',
        'description' => 'La dirección puede haber cambiado o ya no estar disponible.',
        'eyebrow' => 'Página no encontrada',
    ];
    $archivoPagina = 'secciones.php';
}

// Los metadatos de cada ruta se imprimen escapados en la cabecera SEO.
$tituloPagina = $datosPagina['title'] . ' · Álvaro Martín';
$descripcionPagina = $datosPagina['description'];

require __DIR__ . '/templates/cabezado.php';
require __DIR__ . '/templates/menu.php';
?>

<main id="contenido">
    <!-- El título y la descripción cambian según la página; la portada tiene su propio encabezado. -->
    <?php if ($paginaActual !== 'inicio'): ?>
        <section class="page-hero" aria-labelledby="page-title">
            <div class="section-wrap page-hero-inner">
                <p class="eyebrow"><span class="status-dot" aria-hidden="true"></span><?php echo htmlspecialchars($datosPagina['eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p>
                <h1 id="page-title" tabindex="-1"><?php echo htmlspecialchars($datosPagina['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="page-hero-intro"><?php echo htmlspecialchars($datosPagina['description'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </section>
    <?php endif; ?>
    <?php require __DIR__ . '/paginas/' . $archivoPagina; ?>
</main>

<?php require __DIR__ . '/templates/piePagina.php'; ?>
