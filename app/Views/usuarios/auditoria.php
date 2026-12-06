<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-clipboard-list me-2 text-primary"></i>Auditoria</span>
        <a href="<?= url('usuarios') ?>" class="btn btn-sm btn-light">Voltar</a>
    </div>
    <div class="card-body">
        <form class="row g-2 mb-3" method="GET" action="<?= url('auditoria') ?>">
            <div class="col-md-6"><input type="text" name="q" class="form-control" placeholder="Buscar por ação, tabela ou usuário" value="<?= e($q) ?>"></div>
            <div class="col-md-2"><button class="btn btn-outline-primary"><i class="fas fa-search me-1"></i> Buscar</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-sm table-hover datatable">
                <thead><tr><th>Data/Hora</th><th>Usuário</th><th>Ação</th><th>Tabela</th><th>Registro</th><th>Detalhes</th><th>IP</th></tr></thead>
                <tbody>
                <?php foreach ($logs as $l): ?>
                    <tr>
                        <td class="small text-nowrap"><?= format_datetime($l['criado_em']) ?></td>
                        <td class="small"><?= e($l['usuario_nome'] ?: 'sistema') ?></td>
                        <td><span class="badge bg-secondary-subtle text-secondary-emphasis"><?= e($l['acao']) ?></span></td>
                        <td class="small"><?= e($l['tabela_afetada'] ?: '-') ?></td>
                        <td class="small"><?= $l['registro_id'] !== null ? '#' . (int) $l['registro_id'] : '-' ?></td>
                        <td class="small"><?= e($l['detalhes'] ?: '-') ?></td>
                        <td class="small text-muted"><?= e($l['ip'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
