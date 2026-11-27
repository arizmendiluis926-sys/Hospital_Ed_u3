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
                        <form method="post" action="<?= url('especialidades/save') ?>">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= $objSpecialty->getId() ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre</label>
                                <input type="text" id="name" name="name" class="form-control" maxlength="80" required
                                       value="<?= e($objSpecialty->getName()) ?>" placeholder="Ej. Cardiología">
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Descripción</label>
                                <textarea id="description" name="description" rows="4" class="form-control" required
                                          placeholder="¿Qué atiende esta especialidad?"><?= e($objSpecialty->getDescription()) ?></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
                                <a href="<?= url('especialidades') ?>" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
