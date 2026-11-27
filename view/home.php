<?php $config = appConfig(); ?>
<!-- PORTADA DIGITAL -->
<section class="hero-section text-white py-5 position-relative overflow-hidden">
    <i class="fa-solid fa-suitcase-medical hero-cross" aria-hidden="true"></i>
    <div class="container py-4 position-relative" style="z-index:1">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary fs-6 mb-3 fw-bold px-3 py-2 rounded-pill">
                    <i class="fa-solid fa-circle text-accent me-1 small"></i> Urgencias abiertas 24 horas
                </span>
                <h1 class="display-5 fw-bold text-white mb-3">Sistema de gestión hospitalaria <?= e($config['app_name']) ?></h1>
                <p class="lead mb-4">Plataforma para administrar el directorio de <strong>especialidades médicas</strong>,
                    el cuerpo de <strong>doctores</strong> y los usuarios del sistema, con acceso restringido para el personal autorizado.</p>
                <a href="<?= url('especialidades') ?>" class="btn btn-accent btn-lg fw-bold px-4 shadow me-2">
                    Ver especialidades <i class="fa-solid fa-arrow-right ms-1"></i></a>
                <a href="<?= url('login') ?>" class="btn btn-outline-light btn-lg px-4">Acceso del personal</a>
            </div>
        </div>
    </div>
    <div class="hero-bg-overlay"></div>
</section>

<!-- Acceso rápido -->
<section class="py-5">
    <div class="container">
        <h2 class="h3 fw-bold section-title mb-4">Acceso rápido</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="icon-circle mx-auto mb-3"><i class="fa-solid fa-stethoscope fs-4"></i></div>
                        <h3 class="h5 fw-bold">Especialidades</h3>
                        <p class="text-muted small">Consulta las áreas médicas con las que cuenta el hospital.</p>
                        <a href="<?= url('especialidades') ?>" class="btn btn-outline-primary btn-sm">Consultar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="icon-circle accent mx-auto mb-3"><i class="fa-solid fa-user-doctor fs-4"></i></div>
                        <h3 class="h5 fw-bold">Doctores</h3>
                        <p class="text-muted small">Directorio del personal médico (requiere iniciar sesión).</p>
                        <a href="<?= url('doctores') ?>" class="btn btn-outline-accent btn-sm">Entrar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="icon-circle mint mx-auto mb-3"><i class="fa-solid fa-hand-holding-medical fs-4"></i></div>
                        <h3 class="h5 fw-bold">Servicios</h3>
                        <p class="text-muted small">Urgencias, laboratorio, imagenología y más.</p>
                        <a href="<?= url('servicios') ?>" class="btn btn-outline-primary btn-sm">Ver servicios</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Datos académicos del proyecto -->
<section class="py-5 bg-soft border-top" id="proyecto">
    <div class="container">
        <h2 class="h3 fw-bold section-title mb-4">Datos del proyecto</h2>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card team-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Institución</dt>
                            <dd class="col-sm-8"><?= e($config['institucion']) ?></dd>
                            <dt class="col-sm-4">Carrera</dt>
                            <dd class="col-sm-8"><?= e($config['carrera']) ?></dd>
                            <dt class="col-sm-4">Asignatura</dt>
                            <dd class="col-sm-8"><?= e($config['asignatura']) ?> (Grupo <?= e($config['grupo']) ?>)</dd>
                            <dt class="col-sm-4">Profesora</dt>
                            <dd class="col-sm-8"><?= e($config['profesor']) ?></dd>
                            <dt class="col-sm-4">Repositorio</dt>
                            <dd class="col-sm-8 mb-0">
                                <a href="<?= e($config['github_url']) ?>" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-github me-1"></i><?= e($config['github_url']) ?></a>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card team-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-people-group text-primary me-2"></i>Integrantes del equipo</h3>
                        <ol class="mb-0">
                            <?php foreach ($config['integrantes'] as $nombre): ?>
                                <li><?= e($nombre) ?></li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
