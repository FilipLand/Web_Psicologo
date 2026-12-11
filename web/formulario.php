<?php
// Mantiene el acceso antiguo y dirige el formulario a la ruta multipágina actual.
header('Location: index.php#formulario', true, 302);
exit;