<?php
/* ==========================================================================
   FRONT CONTROLLER - único punto de entrada de la aplicación.
   Apache envía aquí todas las peticiones (ver .htaccess).
   ========================================================================== */
session_start();

define('ROOT_PATH', __DIR__);

// Ruta base (p. ej. /hospital_php/hospital cuando corre en htdocs)
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('SCRIPT_DIR', $scriptDir);
define('BASE_URL', $scriptDir);

require_once ROOT_PATH . '/src/loader.php';

$frontController = new FrontController();

// Se ejecuta primero la ruta (los controladores pueden redirigir) y su salida se captura
ob_start();
$frontController->dispatch();
$content = ob_get_clean();

$config = appConfig();
$currentRoute = $frontController->getCurrentRoute();
$flashes = pullFlash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($config['app_name']) ?> | Sistema de gestión hospitalaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/svg+xml" href="<?= asset('imagenes/logo.svg') ?>">
    <link rel="stylesheet" href="<?= asset('style.css') ?>">
</head>
<body>
    <?php include ROOT_PATH . '/view/static/header.php'; ?>
    <?php include ROOT_PATH . '/view/static/navigator.php'; ?>

    <main id="inicio">
        <?php if ($flashes): ?>
            <div class="container pt-3">
                <?php foreach ($flashes as $f): ?>
                    <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
                        <?= e($f['msg']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <?php include ROOT_PATH . '/view/static/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('main.js') ?>"></script>
</body>
</html>
