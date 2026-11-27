<section class="py-5 bg-soft">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <div class="icon-circle accent mx-auto mb-2"><i class="fa-solid fa-user-plus fs-4"></i></div>
                            <h2 class="h4 fw-bold mb-1">Crear cuenta</h2>
                            <p class="text-muted small mb-0">Regístrate para acceder a las secciones administrativas</p>
                        </div>
                        <?php foreach ($errors as $error): ?>
                            <div class="alert alert-danger py-2"><?= e($error) ?></div>
                        <?php endforeach; ?>
                        <form method="post" action="<?= url('registro') ?>">
                            <?= csrfField() ?>
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre</label>
                                <input type="text" id="name" name="name" class="form-control" required value="<?= e($objUser->getName()) ?>">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Teléfono</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" required value="<?= e($objUser->getPhone()) ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Correo electrónico</label>
                                    <input type="email" id="email" name="email" class="form-control" required value="<?= e($objUser->getEmail()) ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Contraseña</label>
                                    <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password2" class="form-label">Confirmar contraseña</label>
                                    <input type="password" id="password2" name="password2" class="form-control" required minlength="8" autocomplete="new-password">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-accent w-100"><i class="fa-solid fa-user-check me-1"></i> Registrarme</button>
                        </form>
                        <p class="text-center small mt-3 mb-0">¿Ya tienes cuenta? <a href="<?= url('login') ?>">Inicia sesión</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
