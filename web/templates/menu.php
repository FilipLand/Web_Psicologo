<?php
// El menú comparte el estado de la ruta para marcar la página activa y poblar tratamientos.
global $paginaActual, $esArticulo, $tratamientos;
?>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?php echo urlPagina('inicio'); ?>" aria-label="Álvaro Martín, ir al inicio">
            <img src="imagenes/marca-consulta.svg" alt="" width="44" height="44">
            <span>alvaro<span class="brand-dot">.</span><small>PSICOLOGÍA</small></span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
            <span class="sr-only">Abrir menú de navegación</span>
            <span class="menu-icon" aria-hidden="true"><i></i><i></i></span>
        </button>
        <nav class="primary-nav" id="primary-navigation" aria-label="Navegación principal">
            <ul class="nav-list">
                <li><a href="<?php echo urlPagina('inicio'); ?>"<?php echo $paginaActual === 'inicio' ? ' aria-current="page"' : ''; ?>>Inicio</a></li>
                <li><a href="<?php echo urlPagina('psicologo'); ?>"<?php echo $paginaActual === 'psicologo' ? ' aria-current="page"' : ''; ?>>Psicólogo</a></li>
                <!-- El desplegable ofrece tanto el catálogo como el acceso directo a cada tratamiento. -->
                <li class="nav-treatments">
                    <details>
                        <summary>Tratamientos <span aria-hidden="true">⌄</span></summary>
                        <ul class="dropdown-list">
                            <li><a href="<?php echo urlPagina('tratamientos'); ?>"<?php echo $paginaActual === 'tratamientos' ? ' aria-current="page"' : ''; ?>>Todos los tratamientos</a></li>
                            <?php foreach ($tratamientos as $slug => $tratamiento): ?>
                                <li><a href="<?php echo urlPagina($slug); ?>"<?php echo $paginaActual === $slug ? ' aria-current="page"' : ''; ?>><?php echo htmlspecialchars($tratamiento['title'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                </li>
                <li><a href="<?php echo urlPagina('testimonios'); ?>"<?php echo $paginaActual === 'testimonios' ? ' aria-current="page"' : ''; ?>>Testimonios</a></li>
                <li><a href="<?php echo urlPagina('tv-prensa'); ?>"<?php echo $paginaActual === 'tv-prensa' ? ' aria-current="page"' : ''; ?>>TV &amp; prensa</a></li>
                <li><a href="<?php echo urlPagina('formulario'); ?>"<?php echo $paginaActual === 'formulario' ? ' aria-current="page"' : ''; ?>>Formulario</a></li>
                <li><a href="<?php echo urlPagina('tarifa'); ?>"<?php echo $paginaActual === 'tarifa' ? ' aria-current="page"' : ''; ?>>Tarifa</a></li>
                <li><a href="<?php echo urlPagina('blog'); ?>"<?php echo $paginaActual === 'blog' || $esArticulo ? ' aria-current="page"' : ''; ?>>Blog</a></li>
                <li><a href="<?php echo urlPagina('contacto'); ?>"<?php echo $paginaActual === 'contacto' ? ' aria-current="page"' : ''; ?>>Contacto</a></li>
            </ul>
        </nav>
    </div>
</header>