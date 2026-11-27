<!-- Listado de especialidades (público). Los botones de administración solo aparecen con sesión. -->
<section class="py-5 bg-soft">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold section-title">Especialidades médicas</h2>
            <p class="text-muted">Conoce las áreas de atención con las que cuenta el hospital</p>
            <div class="row justify-content-center mt-3 g-2">
                <div class="col-md-6">
                    <input type="text" id="filter-items" class="form-control" placeholder="🔍 Filtrar especialidad (ej. Cardiología)...">
                </div>
                <?php if (Auth::check()): ?>
                    <div class="col-md-3">
                        <a href="<?= url('especialidades/new') ?>" class="btn btn-accent w-100"><i class="fa-solid fa-plus me-1"></i> Nueva especialidad</a>
                    </div>
                <?php endif; ?>
            </div>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-danger mt-3"><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>

        <div class="row g-4" id="items-list">
            <?php foreach ($listSpecialty as $s): ?>
                <div class="col-md-4 filter-card" data-nombre="<?= e($s->getName()) ?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="icon-circle mx-auto mb-3"><i class="fa-solid fa-stethoscope fs-4"></i></div>
                            <h3 class="h5 fw-bold mb-2"><?= e($s->getName()) ?></h3>
                            <p class="text-muted small flex-grow-1"><?= e($s->getDescription()) ?></p>
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                <button type="button" class="btn btn-outline-primary btn-sm btn-info-item"
                                        data-title="<?= e($s->getName()) ?>" data-text="<?= e($s->getDescription()) ?>">
                                    <i class="fa-solid fa-eye"></i> Ver
                                </button>
                                <?php if (Auth::check()): ?>
                                    <a href="<?= url('especialidades/edit?id=' . $s->getId()) ?>" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-pen"></i> Editar</a>
                                    <form method="post" action="<?= url('especialidades/delete') ?>" class="d-inline" data-confirm="¿Eliminar la especialidad «<?= e($s->getName()) ?>»?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= $s->getId() ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i> Eliminar</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$listSpecialty && !$errors): ?>
                <p class="text-center text-muted">Aún no hay especialidades registradas.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Modal de detalle -->
<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title h5" id="infoModalLabel"></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="infoModalBody"></div>
        </div>
    </div>
</div>
