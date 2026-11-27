<section class="py-5 bg-soft">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h4 fw-bold section-title mb-3"><?= e($titleDlg) ?></h2>
                        <?php foreach ($errors as $error): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endforeach; ?>
                        <?php if (!$specialties): ?>
                            <div class="alert alert-warning">Primero registra al menos una <a href="<?= url('especialidades/new') ?>">especialidad</a>.</div>
                        <?php endif; ?>
                        <form method="post" action="<?= url('doctores/save') ?>">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= $objDoctor->getId() ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre completo</label>
                                <input type="text" id="name" name="name" class="form-control" required value="<?= e($objDoctor->getName()) ?>" placeholder="Dra. Ana López">
                            </div>
                            <div class="mb-3">
                                <label for="license" class="form-label">Cédula profesional</label>
                                <input type="text" id="license" name="license" class="form-control" required maxlength="20" value="<?= e($objDoctor->getLicense()) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="specialty_id" class="form-label">Especialidad</label>
                                <select id="specialty_id" name="specialty_id" class="form-select" required>
                                    <option value="">Selecciona...</option>
                                    <?php foreach ($specialties as $id => $name): ?>
                                        <option value="<?= $id ?>" <?= $objDoctor->getSpecialtyId() === $id ? 'selected' : '' ?>><?= e($name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Teléfono</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" required value="<?= e($objDoctor->getPhone()) ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Correo electrónico</label>
                                    <input type="email" id="email" name="email" class="form-control" required value="<?= e($objDoctor->getEmail()) ?>">
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
                                <a href="<?= url('doctores') ?>" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
