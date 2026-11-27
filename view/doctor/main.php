<!-- Directorio de doctores (sección protegida) -->
<section class="py-5 bg-soft">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold section-title">Directorio de doctores</h2>
            <p class="text-muted">Personal médico registrado en el hospital</p>
            <div class="row justify-content-center mt-3 g-2">
                <div class="col-md-6">
                    <input type="text" id="filter-items" class="form-control" placeholder="🔍 Filtrar por nombre de doctor...">
                </div>
                <div class="col-md-3">
                    <a href="<?= url('doctores/new') ?>" class="btn btn-accent w-100"><i class="fa-solid fa-plus me-1"></i> Nuevo doctor</a>
                </div>
            </div>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-danger mt-3"><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>

        <div class="table-responsive bg-white shadow-sm rounded">
            <table class="table table-hospital table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nombre</th><th>Cédula</th><th>Especialidad</th><th>Teléfono</th><th>Correo</th><th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="items-list">
                    <?php foreach ($listDoctor as $d): ?>
                        <tr class="filter-card" data-nombre="<?= e($d->getName()) ?>">
                            <td class="fw-semibold"><?= e($d->getName()) ?></td>
                            <td><?= e($d->getLicense()) ?></td>
                            <td><span class="badge bg-primary"><?= e($specialties[$d->getSpecialtyId()] ?? 'Sin asignar') ?></span></td>
                            <td><?= e($d->getPhone()) ?></td>
                            <td><a href="mailto:<?= e($d->getEmail()) ?>"><?= e($d->getEmail()) ?></a></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= url('doctores/edit?id=' . $d->getId()) ?>" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-pen"></i> Editar</a>
                                <form method="post" action="<?= url('doctores/delete') ?>" class="d-inline" data-confirm="¿Eliminar al doctor «<?= e($d->getName()) ?>»?">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= $d->getId() ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i> Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$listDoctor && !$errors): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Aún no hay doctores registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
