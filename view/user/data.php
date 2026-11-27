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
                        <?php $isEdit = $objUser->getId() > 0; ?>
                        <form method="post" action="<?= url('usuarios/save') ?>">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= $objUser->getId() ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre</label>
                                <input type="text" id="name" name="name" class="form-control" required value="<?= e($objUser->getName()) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Teléfono</label>
                                <input type="tel" id="phone" name="phone" class="form-control" required value="<?= e($objUser->getPhone()) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" id="email" name="email" class="form-control" required value="<?= e($objUser->getEmail()) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" id="password" name="password" class="form-control" minlength="8"
                                       <?= $isEdit ? '' : 'required' ?> autocomplete="new-password"
                                       placeholder="<?= $isEdit ? 'Déjala vacía para conservar la actual' : 'Mínimo 8 caracteres' ?>">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
                                <a href="<?= url('usuarios') ?>" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
