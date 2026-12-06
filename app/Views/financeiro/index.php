<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card stat-card"><div class="card-body"><div class="text-muted small">A receber (pendente)</div><div class="fs-4 fw-bold text-success"><?= money($aReceber) ?></div><?php if ($vencidasReceber): ?><div class="small text-danger"><?= $vencidasReceber ?> vencida(s)</div><?php endif; ?></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card"><div class="card-body"><div class="text-muted small">A pagar (pendente)</div><div class="fs-4 fw-bold text-danger"><?= money($aPagar) ?></div><?php if ($vencidasPagar): ?><div class="small text-danger"><?= $vencidasPagar ?> vencida(s)</div><?php endif; ?></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card"><div class="card-body"><div class="text-muted small">Recebido no mês</div><div class="fs-4 fw-bold"><?= money($recebidoMes) ?></div></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card"><div class="card-body"><div class="text-muted small">Saldo do mês</div><div class="fs-4 fw-bold <?= $saldoMes >= 0 ? 'text-success' : 'text-danger' ?>"><?= money($saldoMes) ?></div></div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-chart-column me-2 text-primary"></i>Recebimentos x Pagamentos (6 meses)</div>
            <div class="card-body"><canvas id="chartFinanceiro" height="110"></canvas></div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-arrow-down me-2 text-success"></i>Últimas contas a receber</span>
                <a href="<?= url('financeiro/contas-receber') ?>" class="small">Ver todas</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                    <?php foreach ($ultimasReceber as $c): ?>
                        <tr>
                            <td class="small"><?= e($c['descricao']) ?><br><span class="text-muted"><?= e($c['cliente_nome'] ?: '-') ?></span></td>
                            <td class="text-end"><?= money($c['valor']) ?></td>
                            <td class="text-end"><span class="badge bg-<?= $c['status'] === 'pago' ? 'success' : ($c['status'] === 'parcial' ? 'warning' : 'secondary') ?>"><?= e(ucfirst($c['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($ultimasReceber)): ?><tr><td class="text-center text-muted py-3">Nenhuma conta.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-bolt me-2 text-primary"></i>Ações rápidas</div>
            <div class="card-body d-grid gap-2">
                <a href="<?= url('financeiro/contas-receber') ?>" class="btn btn-outline-success"><i class="fas fa-plus me-1"></i> Nova conta a receber</a>
                <a href="<?= url('financeiro/contas-pagar') ?>" class="btn btn-outline-danger"><i class="fas fa-plus me-1"></i> Nova conta a pagar</a>
                <a href="<?= url('financeiro/caixa') ?>" class="btn btn-outline-primary"><i class="fas fa-cash-register me-1"></i> Abrir caixa</a>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-arrow-up me-2 text-danger"></i>Últimas contas a pagar</span>
                <a href="<?= url('financeiro/contas-pagar') ?>" class="small">Ver todas</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                    <?php foreach ($ultimasPagar as $c): ?>
                        <tr>
                            <td class="small"><?= e($c['descricao']) ?></td>
                            <td class="text-end"><?= money($c['valor']) ?></td>
                            <td class="text-end"><span class="badge bg-<?= $c['status'] === 'pago' ? 'success' : ($c['status'] === 'parcial' ? 'warning' : 'secondary') ?>"><?= e(ucfirst($c['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($ultimasPagar)): ?><tr><td class="text-center text-muted py-3">Nenhuma conta.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var el = document.getElementById('chartFinanceiro');
    if (!el || typeof Chart === 'undefined') return;
    new Chart(el, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($meses, 'label')) ?>,
            datasets: [
                { label: 'Recebido', data: <?= json_encode(array_column($meses, 'receber')) ?>, backgroundColor: '#198754', borderRadius: 4 },
                { label: 'Pago', data: <?= json_encode(array_column($meses, 'pagar')) ?>, backgroundColor: '#dc3545', borderRadius: 4 }
            ]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } }
    });
});
</script>
