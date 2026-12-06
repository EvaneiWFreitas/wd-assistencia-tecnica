<?php use App\Core\License; $venc = $licenca['data_vencimento'] ?? null; ?>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card mb-3 border-<?= $ativa ? 'success' : 'danger' ?>">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-key me-2"></i>Licença atual</span>
                <span class="badge bg-<?= $ativa ? 'success' : 'danger' ?>"><?= $ativa ? 'Ativa' : 'Inativa / expirada' ?></span>
            </div>
            <div class="card-body">
                <?php if ($licenca): ?>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Tipo</span><span class="fw-semibold"><?= e(License::typeLabel($licenca['tipo'])) ?></span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Início</span><span><?= format_date($licenca['data_inicio']) ?></span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Vencimento</span><span><?= $venc ? format_date($venc) : 'Ilimitada' ?></span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Dias restantes</span><span class="fw-semibold <?= ($diasRestantes !== null && $diasRestantes <= 7) ? 'text-danger' : '' ?>"><?= $diasRestantes === null ? '—' : $diasRestantes ?></span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Bloqueada</span><span class="badge bg-<?= $licenca['bloqueado'] ? 'danger' : 'secondary' ?>"><?= $licenca['bloqueado'] ? 'Sim' : 'Não' ?></span></div>
                    <?php if ($licenca['chave']): ?><div class="d-flex justify-content-between py-1"><span class="text-muted">Chave</span><span class="small text-break"><?= e($licenca['chave']) ?></span></div><?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-info small mb-0">Nenhuma licença registrada. O sistema opera em modo de configuração inicial. Ative uma licença abaixo.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-plus-circle me-2 text-primary"></i>Ativar nova licença</div>
            <div class="card-body">
                <form method="POST" action="<?= url('licenca/ativar') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select">
                            <?php foreach (['demo' => 'Demonstração (7 dias)', 'mensal' => 'Mensal (30 dias)', 'trimestral' => 'Trimestral (90 dias)', 'semestral' => 'Semestral (180 dias)', 'anual' => 'Anual (365 dias)', 'vitalicia' => 'Vitalícia', 'personalizada' => 'Personalizada'] as $v => $l): ?>
                                <?php if ($v === 'personalizada') continue; ?><option value="<?= $v ?>"><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label small">Início</label><input type="date" name="data_inicio" class="form-control" value="<?= date('Y-m-d') ?>"></div>
                        <div class="col-6"><label class="form-label small">Vencimento (opcional)</label><input type="date" name="data_vencimento" class="form-control"></div>
                    </div>
                    <div class="mb-3"><label class="form-label small">Chave (opcional)</label><input type="text" name="chave" class="form-control"></div>
                    <button class="btn btn-primary w-100"><i class="fas fa-check me-1"></i> Ativar licença</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-clock me-2 text-primary"></i>Renovar</div>
            <div class="card-body">
                <form method="POST" action="<?= url('licenca/renovar') ?>" class="row g-2 align-items-end">
                    <?= csrf_field() ?>
                    <div class="col-md-5">
                        <label class="form-label small">Adicionar dias</label>
                        <select name="dias" class="form-select">
                            <option value="30">+30 dias</option>
                            <option value="90">+90 dias</option>
                            <option value="180">+180 dias</option>
                            <option value="365">+365 dias</option>
                        </select>
                    </div>
                    <div class="col-md-4"><button class="btn btn-success w-100"><i class="fas fa-rotate me-1"></i> Renovar licença</button></div>
                </form>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-lock me-2 text-primary"></i>Controle de acesso</div>
            <div class="card-body d-flex gap-2">
                <form method="POST" action="<?= url('licenca/bloquear') ?>" data-confirm="Bloquear o sistema agora?">
                    <?= csrf_field() ?><input type="hidden" name="acao" value="bloquear">
                    <button class="btn btn-outline-danger"><i class="fas fa-lock me-1"></i> Bloquear sistema</button>
                </form>
                <form method="POST" action="<?= url('licenca/bloquear') ?>">
                    <?= csrf_field() ?><input type="hidden" name="acao" value="desbloquear">
                    <button class="btn btn-outline-success"><i class="fas fa-lock-open me-1"></i> Desbloquear</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fas fa-list me-2 text-primary"></i>Histórico de licenças</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Tipo</th><th>Início</th><th>Vencimento</th><th>Status</th><th>Bloqueada</th></tr></thead>
                        <tbody>
                        <?php if (empty($historico)): ?><tr><td colspan="5" class="text-center text-muted py-3">Sem registros.</td></tr><?php endif; ?>
                        <?php foreach ($historico as $h): ?>
                            <tr>
                                <td><?= e(License::typeLabel($h['tipo'])) ?></td>
                                <td class="small"><?= format_date($h['data_inicio']) ?></td>
                                <td class="small"><?= $h['data_vencimento'] ? format_date($h['data_vencimento']) : 'Ilimitada' ?></td>
                                <td><span class="badge bg-secondary"><?= e(ucfirst($h['status'])) ?></span></td>
                                <td><?= $h['bloqueado'] ? '<span class="badge bg-danger">Sim</span>' : '<span class="badge bg-light text-dark">Não</span>' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
