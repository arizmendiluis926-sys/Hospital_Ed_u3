<!-- Cabecera principal -->
<header class="site-header py-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="<?= url('') ?>" class="d-flex align-items-center gap-3 text-decoration-none">
            <img src="<?= asset('imagenes/logo.svg') ?>" alt="Logotipo del Hospital Vida Plena" class="logo-img">
            <div>
                <span class="h4 mb-0 fw-bold text-primary d-block"><?= e($config['app_name']) ?></span>
                <small class="text-muted">Cuidamos de ti y de tu familia</small>
            </div>
        </a>
        <nav aria-label="Acceso de usuario">
            <ul class="nav align-items-center">
                <?php if (!Auth::check()): ?>
                    <li class="nav-item"><a href="<?= url('registro') ?>" class="btn btn-sm btn-outline-primary ms-2"><i class="fa-solid fa-user-plus me-1"></i> Registrarse</a></li>
                    <li class="nav-item"><a href="<?= url('login') ?>" class="btn btn-sm btn-primary ms-2"><i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar sesión</a></li>
                <?php else: ?>
                    <li class="nav-item me-2 small text-muted"><i class="fa-solid fa-user-doctor me-1 text-primary"></i> <?= e(Auth::userName()) ?></li>
                    <li class="nav-item">
                        <form method="post" action="<?= url('logout') ?>" class="m-0">
                            <?= csrfField() ?>
                            <button type="submit" class="btn btn-sm btn-outline-accent"><i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
