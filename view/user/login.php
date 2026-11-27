<section class="py-5 bg-soft">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <div class="icon-circle mx-auto mb-2"><i class="fa-solid fa-user-lock fs-4"></i></div>
                            <h2 class="h4 fw-bold mb-1">Acceso del personal</h2>
                            <p class="text-muted small mb-0">Ingresa con tu correo y contraseña</p>
                        </div>
                        <?php foreach ($errors as $error): ?>
                            <div class="alert alert-danger py-2"><?= e($error) ?></div>
                        <?php endforeach; ?>
                        <form method="post" action="<?= url('login') ?>">
                            <?= csrfField() ?>
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" id="email" name="email" class="form-control" required autofocus value="<?= e($email) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <input type="password" id="password" name="password" class="form-control" required>
                                    <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="password" aria-label="Mostrar u ocultar contraseña"><i class="fa-solid fa-eye"></i></button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-right-to-bracket me-1"></i> Entrar</button>
                        </form>
                        <p class="text-center small mt-3 mb-0">¿No tienes cuenta? <a href="<?= url('registro') ?>">Regístrate</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
