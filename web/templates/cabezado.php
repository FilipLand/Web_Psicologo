<?php
// Estos metadatos los prepara index.php para cada ruta antes de incluir la cabecera.
global $tituloPagina, $descripcionPagina;
?>
<!doctype html>
<html lang="es">
<head>
    <!-- Configuración básica del documento y metadatos preparados por index.php. -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo htmlspecialchars($descripcionPagina, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="theme-color" content="#F0F8FF">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_ES">
    <meta property="og:title" content="<?php echo htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($descripcionPagina, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" href="imagenes/marca-consulta.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/funciones.js" defer></script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Álvaro Martín · Psicología cercana",
      "inLanguage": "es"
    }
    </script>
</head>
<body>
<a class="skip-link" href="#contenido">Saltar al contenido principal</a>