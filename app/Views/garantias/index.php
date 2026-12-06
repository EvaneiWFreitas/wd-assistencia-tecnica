<div class="row g-3 mb-3">
    <div class="col-4"><div class="card stat-card"><div class="card-body"><div class="text-muted small">Garantias ativas</div><div class="fs-3 fw-bold text-success"><?= $ativas ?></div></div></div></div>
    <div class="col-4"><div class="card stat-card"><div class="card-body"><div class="text-muted small">Vencidas</div><div class="fs-3 fw-bold text-danger"><?= $vencidas ?></div></div></div></div>
    <div class="col-4"><div class="card stat-card"><div class="card-body"><div class="text-muted small">Acionadas</div><div class="fs-3 fw-bold text-warning"><?= $acionadas ?></div></div></div></div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-shield-halved me-2 text-primary"></i>Garantias</div>
    <div class="card-body">
        <form class="row g-2 mb-3" method="GET" action="<?= url('garantias') ?>">
            <div class="col-md-5"><input type="text" name="q" class="form-control" placeholder="Cliente ou nº da OS" value="<?= e($q) ?>"></div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Todos os status</option>
                    <?php foreach (['ativa','acionada','cancelada','expirada'] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-outline-primary"><i class="fas fa-filter me-1"></i> Filtrar</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>OS</th><th>Cliente</th><th>Equipamento</th><th>Entrega</th><th>Vencimento</th><th>Status</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                <?php foreach ($garantias as $g):
                    $vencida = $g['status'] === 'ativa' && $g['data_vencimento'] && $g['data_vencimento'] < date('Y-m-d');
                    $colors = ['ativa' => 'success', 'acionada' => 'warning', 'cancelada' => 'secondary', 'expirada' => 'dark'];
                    $cor = $vencida ? 'danger' : ($colors[$g['status']] ?? 'secondary');
                ?>
                    <tr>
                        <td><?= $g['os_id'] ? '<a href="' . url('os/ver/' . $g['os_id']) . '">' . e($g['numero_os']) . '</a>' : e($g['numero_os']) ?></td>
                        <td><?= e($g['cliente_nome'] ?: '-') ?></td>
                        <td class="small"><?= e(trim(($g['tipo_equipamento'] ?? '') . ' ' . ($g['modelo'] ?? ''))) ?: '-' ?></td>
                        <td class="small"><?= format_date($g['data_entrega']) ?></td>
                        <td class="small"><?= format_date($g['data_vencimento']) ?><?= $vencida ? ' <span class="badge bg-danger">vencida</span>' : '' ?></td>
                        <td><span class="badge bg-<?= $cor ?>"><?= e(ucfirst($g['status'])) ?></span></td>
                        <td class="text-end text-nowrap">
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Alterar</button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <?php foreach (['ativa','acionada','cancelada','expirada'] as $s): ?>
                                        <li>
                                            <form method="POST" action="<?= url('garantias/status/' . $g['id']) ?>">
                                                <?= csrf_field() ?><input type="hidden" name="status" value="<?= $s ?>">
                                                <button class="dropdown-item">Marcar como <?= ucfirst($s) ?></button>
                                            </form>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <form method="POST" action="<?= url('garantias/excluir/' . $g['id']) ?>" class="d-inline" data-confirm="Excluir a garantia da OS <?= e($g['numero_os']) ?>?">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
