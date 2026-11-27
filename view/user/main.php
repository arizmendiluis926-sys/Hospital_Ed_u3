<!-- Gestión de usuarios (sección protegida) -->
<section class="py-5 bg-soft">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold section-title">Usuarios del sistema</h2>
            <p class="text-muted">Personal con acceso a las secciones administrativas</p>
            <div class="row justify-content-center mt-3 g-2">
                <div class="col-md-6">
                    <input type="text" id="filter-items" class="form-control" placeholder="🔍 Filtrar por nombre...">
                </div>
                <div class="col-md-3">
                    <a href="<?= url('usuarios/new') ?>" class="btn btn-accent w-100"><i class="fa-solid fa-user-plus me-1"></i> Nuevo usuario</a>
                </div>
            </div>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-danger mt-3"><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>

        <div class="table-responsive bg-white shadow-sm rounded">
            <table class="table table-hospital table-hover align-middle mb-0">
                <thead>
                    <tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th class="text-end">Acciones</th></tr>
                </thead>
                <tbody id="items-list">
                    <?php foreach ($listUser as $u): ?>
                        <tr class="filter-card" data-nombre="<?= e($u->getName()) ?>">
                            <td class="fw-semibold"><?= e($u->getName()) ?>
                                <?php if ($u->getId() === Auth::userId()): ?><span class="badge bg-success ms-1">Tú</span><?php endif; ?>
                            </td>
                            <td><?= e($u->getEmail()) ?></td>
                            <td><?= e($u->getPhone()) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= url('usuarios/edit?id=' . $u->getId()) ?>" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-pen"></i> Editar</a>
                                <?php if ($u->getId() !== Auth::userId()): ?>
                                    <form method="post" action="<?= url('usuarios/delete') ?>" class="d-inline" data-confirm="¿Eliminar al usuario «<?= e($u->getName()) ?>»?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= $u->getId() ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i> Eliminar</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
