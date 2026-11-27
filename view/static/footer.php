<!-- Pie de página -->
<footer class="site-footer text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4" id="pie-contacto">
            <div class="col-lg-6">
                <section>
                    <h2 class="h4 fw-bold text-white mb-3"><i class="fa-solid fa-hospital me-2 text-accent"></i><?= e($config['app_name']) ?></h2>
                    <address class="fst-normal text-white-50">
                        <p class="mb-2"><i class="fa-solid fa-location-dot me-2 text-accent"></i> Boulevard Cuauhnáhuac No. 566, Jiutepec, Morelos</p>
                        <p class="mb-2"><i class="fa-solid fa-envelope me-2 text-accent"></i> <a href="mailto:contacto@vidaplena.test" class="text-white text-decoration-none hover-accent">contacto@vidaplena.test</a></p>
                        <p class="mb-0"><i class="fa-solid fa-phone me-2 text-accent"></i> Urgencias 24 h: <a href="tel:+527770000000" class="text-white text-decoration-none hover-accent">+52 777 000 0000</a></p>
                    </address>
                </section>
            </div>
            <div class="col-lg-6">
                <h2 class="h6 fw-bold text-uppercase text-white-50">Enlaces rápidos</h2>
                <ul class="list-unstyled mb-0">
                    <li><a class="text-white text-decoration-none hover-accent" href="<?= url('servicios') ?>">Servicios</a></li>
                    <li><a class="text-white text-decoration-none hover-accent" href="<?= url('especialidades') ?>">Especialidades</a></li>
                    <li><a class="text-white text-decoration-none hover-accent" href="<?= url('contacto') ?>">Contacto</a></li>
                    <li><a class="text-white text-decoration-none hover-accent" href="<?= e($config['github_url']) ?>" target="_blank" rel="noopener">Repositorio en GitHub</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="text-center text-white-50 small">
            <p class="mb-0">&copy; <?= date('Y') ?> <?= e($config['app_name']) ?> · Proyecto académico — <?= e($config['asignatura']) ?>, UPEMOR.</p>
        </div>
    </div>
</footer>
