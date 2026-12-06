<div class="row g-3">
    <?php
    $icons = [
        'os' => 'fa-clipboard-list', 'financeiro-receber' => 'fa-arrow-down', 'financeiro-pagar' => 'fa-arrow-up',
        'estoque' => 'fa-boxes-stacked', 'clientes' => 'fa-users', 'tecnicos' => 'fa-screwdriver-wrench',
        'garantias' => 'fa-shield-halved', 'orcamentos' => 'fa-file-invoice-dollar',
    ];
    foreach ($tipos as $key => $label): ?>
        <div class="col-md-6 col-lg-3">
            <a href="<?= url('relatorios/' . $key) ?>" class="card stat-card text-decoration-none h-100">
                <div class="card-body text-center py-4">
                    <i class="fas <?= $icons[$key] ?? 'fa-chart-simple' ?> fa-2x text-primary mb-2"></i>
                    <div class="fw-semibold text-body"><?= e($label) ?></div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
