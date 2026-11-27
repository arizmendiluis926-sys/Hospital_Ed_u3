<!-- Servicios del hospital (contenido estático) -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold section-title">Nuestros servicios</h2>
            <p class="text-muted">Atención integral con tecnología moderna y personal capacitado.</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-items" class="form-control" placeholder="🔍 Filtrar servicio (ej. Laboratorio)...">
                </div>
            </div>
        </div>
        <div class="row g-4" id="items-list">
            <?php
            $servicios = [
                ['Urgencias 24 h',   'fa-truck-medical',       'accent', 'Atención inmediata todos los días del año con triaje por prioridad.'],
                ['Laboratorio',      'fa-flask-vial',          '',       'Estudios clínicos con resultados digitales en menos de 24 horas.'],
                ['Imagenología',     'fa-x-ray',               'dark',   'Rayos X, ultrasonido y tomografía con interpretación especializada.'],
                ['Hospitalización',  'fa-bed-pulse',           'mint',   'Habitaciones individuales y compartidas con monitoreo continuo.'],
                ['Farmacia',         'fa-pills',               '',       'Medicamentos y material de curación disponibles dentro del hospital.'],
                ['Quirófanos',       'fa-user-nurse',          'accent', 'Cirugía programada y de urgencia con equipos de última generación.'],
            ];
            foreach ($servicios as [$nombre, $icono, $color, $desc]): ?>
                <div class="col-md-4 filter-card" data-nombre="<?= e($nombre) ?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4">
                            <div class="icon-circle <?= $color ?> mx-auto mb-3"><i class="fa-solid <?= $icono ?> fs-4"></i></div>
                            <h3 class="h5 fw-bold mb-2"><?= e($nombre) ?></h3>
                            <p class="text-muted small mb-0"><?= e($desc) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
