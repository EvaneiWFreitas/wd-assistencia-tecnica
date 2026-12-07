<?php
$cards = [
    ['Clientes', $totalClientes, 'fa-users', 'bg-grad-blue', url('clientes')],
    ['Equipamentos', $totalEquipamentos, 'fa-tv', 'bg-grad-teal', url('equipamentos')],
    ['OS Abertas', $osAbertas, 'fa-file-circle-plus', 'bg-grad-orange', url('os')],
    ['Em Andamento', $osAndamento, 'fa-screwdriver-wrench', 'bg-grad-purple', url('os')],
    ['Aguardando Peças', $aguardandoPecas, 'fa-hourglass-half', 'bg-grad-slate', url('os')],
    ['Aguardando Retirada', $aguardandoRetirada, 'fa-hand-holding-box', 'bg-grad-teal', url('os')],
    ['Entregues', $entregues, 'fa-circle-check', 'bg-grad-green', url('os')],
    ['Canceladas / Sem Conserto', $canceladas, 'fa-ban', 'bg-grad-red', url('os')],
];
$moneyCards = [
    ['Faturamento do Dia', $faturamentoDia, 'fa-sack-dollar', 'bg-grad-green'],
    ['Faturamento do Mês', $faturamentoMes, 'fa-calendar-day', 'bg-grad-blue'],
    ['Faturamento do Ano', $faturamentoAno, 'fa-calendar', 'bg-grad-teal'],
    ['Despesas do Mês', $despesasMes, 'fa-arrow-trend-down', 'bg-grad-red'],
    ['Lucro Estimado (Mês)', $lucroMes, 'fa-chart-line', 'bg-grad-purple'],
    ['Contas a Receber', $contasReceber, 'fa-hand-holding-dollar', 'bg-grad-orange'],
];
$statusList = status_os_list();
$statusLabels = [];
$statusData = [];
$statusColors = ['#1466d8','#0dcaf0','#0dcaf0','#ffc107','#16a34a','#dc3545','#ffc107','#ffc107','#0dcaf0','#1466d8','#16a34a','#475569','#6c757d'];
foreach ($statusCounts as $s => $q) {
    $statusLabels[] = $statusList[$s][0] ?? $s;
    $statusData[] = $q;
}
?>
<div class="row g-3 mb-2">
    <?php foreach ($cards as $c): ?>
        <div class="col-6 col-md-4 col-xl-3">
            <a href="<?= $c[4] ?>" class="text-decoration-none">
                <div class="stat-card <?= $c[3] ?>">
                    <i class="fas <?= $c[2] ?> stat-icon"></i>
                    <div class="stat-value"><?= (int) $c[1] ?></div>
                    <div class="stat-label"><?= e($c[0]) ?></div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
    <?php foreach ($moneyCards as $c): ?>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="stat-card <?= $c[3] ?>">
                <i class="fas <?= $c[2] ?> stat-icon"></i>
                <div class="stat-value" style="font-size:1.35rem"><?= money($c[1]) ?></div>
                <div class="stat-label"><?= e($c[0]) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-globe me-2 text-primary"></i>Site Público / Solicitações</span>
        <a href="<?= url('solicitacoes') ?>" class="btn btn-sm btn-outline-primary">Gerenciar</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="border rounded p-3 h-100">
                    <div class="fw-semibold mb-1"><i class="fas fa-file-pen me-2 text-primary"></i>Cadastro e solicitação de serviço</div>
                    <div class="text-muted small mb-2">Receba e acompanhe pedidos enviados pelo formulário do site.</div>
                    <a href="<?= url('solicitacoes') ?>" class="small text-decoration-none">Ver solicitações</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3 h-100">
                    <div class="fw-semibold mb-1"><i class="fas fa-calculator me-2 text-primary"></i>Peça seu orçamento</div>
                    <div class="text-muted small mb-2">Gerencie os pedidos de orçamento recebidos pela página principal.</div>
                    <a href="<?= url('solicitacoes') ?>" class="small text-decoration-none">Gerenciar solicitações</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3 h-100">
                    <div class="fw-semibold mb-1"><i class="fas fa-magnifying-glass me-2 text-primary"></i>Consulte o status da sua OS</div>
                    <div class="text-muted small mb-2">Acompanhe as consultas e OS abertas pelos clientes no site.</div>
                    <a href="<?= url('consulta') ?>" target="_blank" class="small text-decoration-none">Abrir consulta pública</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-column me-2 text-primary"></i>Faturamento (últimos 6 meses)</span>
            </div>
            <div class="card-body">
                <canvas id="chartFaturamento" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-pie me-2 text-primary"></i>OS por Status</div>
            <div class="card-body">
                <?php if (empty($statusData)): ?>
                    <div class="empty-state"><i class="fas fa-clipboard"></i><p>Sem ordens de serviço ainda.</p></div>
                <?php else: ?>
                    <canvas id="chartStatus" height="180"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-toolbox me-2 text-primary"></i>Serviços Mais Realizados</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Serviço</th><th class="text-end">Qtd</th></tr></thead>
                    <tbody>
                    <?php if (empty($servicosTop)): ?>
                        <tr><td colspan="2" class="text-center text-muted py-3">Sem dados</td></tr>
                    <?php else: foreach ($servicosTop as $s): ?>
                        <tr><td><?= e($s['nome']) ?></td><td class="text-end"><?= (int) $s['qtd'] ?></td></tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-bug me-2 text-danger"></i>Defeitos Mais Frequentes</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Defeito</th><th class="text-end">Qtd</th></tr></thead>
                    <tbody>
                    <?php if (empty($defeitosTop)): ?>
                        <tr><td colspan="2" class="text-center text-muted py-3">Sem dados</td></tr>
                    <?php else: foreach ($defeitosTop as $d): ?>
                        <tr><td><?= e(mb_strimwidth($d['defeito'], 0, 40, '...')) ?></td><td class="text-end"><?= (int) $d['qtd'] ?></td></tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-user-gear me-2 text-success"></i>Técnicos Mais Produtivos</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Técnico</th><th class="text-end">OS</th></tr></thead>
                    <tbody>
                    <?php if (empty($tecnicosTop)): ?>
                        <tr><td colspan="2" class="text-center text-muted py-3">Sem dados</td></tr>
                    <?php else: foreach ($tecnicosTop as $t): ?>
                        <tr><td><?= e($t['nome']) ?></td><td class="text-end"><?= (int) $t['qtd'] ?></td></tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-clock-rotate-left me-2 text-primary"></i>Últimas Movimentações</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>OS</th><th>Cliente</th><th>Status</th><th>Usuário</th><th>Data</th></tr></thead>
                        <tbody>
                        <?php if (empty($ultimas)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Sem movimentações</td></tr>
                        <?php else: foreach ($ultimas as $u):
                            $info = status_os_info($u['status_novo'] ?? '');
                        ?>
                            <tr>
                                <td><a href="<?= url('os/ver/' . $u['os_id']) ?>"><?= e($u['numero']) ?></a></td>
                                <td><?= e($u['cliente_nome']) ?></td>
                                <td><span class="badge bg-<?= $info['color'] ?> badge-status"><?= e($info['label']) ?></span></td>
                                <td><?= e($u['usuario_nome'] ?: '-') ?></td>
                                <td class="text-muted small"><?= format_datetime($u['criado_em']) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-triangle-exclamation me-2 text-warning"></i>Alertas</span>
                <a href="<?= url('pecas') ?>" class="small text-decoration-none">Ver estoque</a>
            </div>
            <div class="card-body p-0">
                <?php if ($garantiasExpirando > 0): ?>
                    <div class="alert alert-warning m-2 py-2 small mb-0"><i class="fas fa-shield-halved me-1"></i> <?= $garantiasExpirando ?> garantia(s) expirando em 15 dias.</div>
                <?php endif; ?>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Peça em estoque mínimo</th><th class="text-end">Saldo</th></tr></thead>
                    <tbody>
                    <?php if (empty($estoqueBaixo)): ?>
                        <tr><td colspan="2" class="text-center text-muted py-3">Estoque saudável</td></tr>
                    <?php else: foreach ($estoqueBaixo as $p): ?>
                        <tr><td><?= e($p['descricao']) ?></td><td class="text-end"><span class="badge bg-danger"><?= number_br($p['quantidade']) ?></span></td></tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
const faturaCtx = document.getElementById('chartFaturamento');
if (faturaCtx) {
  new Chart(faturaCtx, {
    type: 'bar',
    data: {
      labels: <?= json_encode($meses) ?>,
      datasets: [{
        label: 'Faturamento (R$)',
        data: <?= json_encode($faturas) ?>,
        backgroundColor: 'rgba(20,102,216,.75)',
        borderRadius: 8
      }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });
}
const statusCtx = document.getElementById('chartStatus');
if (statusCtx) {
  new Chart(statusCtx, {
    type: 'doughnut',
    data: {
      labels: <?= json_encode($statusLabels) ?>,
      datasets: [{
        data: <?= json_encode($statusData) ?>,
        backgroundColor: <?= json_encode(array_slice($statusColors, 0, max(1, count($statusData)))) ?>
      }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } } } }
  });
}
</script>
<?php $scripts = ob_get_clean(); ?>
