<?php
/* Menú principal. Las opciones de administración solo aparecen con sesión iniciada. */
$items = [
    ['/',               'Inicio',        'fa-house'],
    ['/servicios',      'Servicios',     'fa-hand-holding-medical'],
    ['/especialidades', 'Especialidades','fa-stethoscope'],
    ['/contacto',       'Contacto',      'fa-envelope'],
];
if (Auth::check()) {
    $items[] = ['/doctores', 'Doctores', 'fa-user-doctor'];
    $items[] = ['/usuarios', 'Usuarios', 'fa-users-gear'];
}
$isActive = fn(string $r) => $r === '/' ? $currentRoute === '/' : str_starts_with($currentRoute, $r);
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-hospital sticky-top shadow-sm" aria-label="Navegación principal">
    <div class="container">
        <a class="navbar-brand d-lg-none fw-bold" href="<?= url('') ?>"><?= e($config['app_name']) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <?php foreach ($items as [$route, $label, $icon]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive($route) ? 'active' : '' ?>" href="<?= url($route) ?>">
                            <i class="fa-solid <?= $icon ?> me-1"></i> <?= e($label) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>
