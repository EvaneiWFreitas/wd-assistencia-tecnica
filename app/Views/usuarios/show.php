<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-user-gear me-2 text-primary"></i>Dados do usuário</span>
                <a href="<?= url('usuarios/editar/' . $usuario['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <?php if (!empty($usuario['foto'])): ?>
                        <a href="<?= url('public/' . $usuario['foto']) ?>" target="_blank"><img src="<?= url('public/' . $usuario['foto']) ?>" alt="Foto do usuário" class="rounded-circle" style="height:72px;width:72px;object-fit:cover"></a>
                    <?php else: ?>
                        <span class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle" style="height:72px;width:72px"><i class="fas fa-user-shield fa-2x"></i></span>
                    <?php endif; ?>
                    <div>
                        <h5 class="mb-1"><?= e($usuario['nome']) ?></h5>
                        <span class="badge bg-<?= $usuario['perfil_slug'] === 'super_admin' ? 'dark' : 'primary-subtle text-primary-emphasis' ?>"><?= e($usuario['perfil_nome']) ?></span>
                        <span class="badge bg-<?= $usuario['status'] ? 'success' : 'secondary' ?>"><?= $usuario['status'] ? 'Ativo' : 'Inativo' ?></span>
                    </div>
                </div>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><i class="fas fa-envelope me-2 text-muted"></i><?= e($usuario['email']) ?></li>
                    <?php if ($usuario['telefone']): ?><li class="mb-2"><i class="fas fa-phone me-2 text-muted"></i><?= e(format_phone($usuario['telefone'])) ?></li><?php endif; ?>
                    <li class="mb-2"><i class="fas fa-screwdriver-wrench me-2 text-muted"></i>Técnico vinculado: <?= e($usuario['tecnico_nome'] ?: '-') ?></li>
                    <li class="mb-2"><i class="fas fa-clock-rotate-left me-2 text-muted"></i>Último acesso: <?= $usuario['ultimo_acesso'] ? format_datetime($usuario['ultimo_acesso']) : 'Nunca' ?></li>
                    <li class="mb-2"><i class="fas fa-calendar-plus me-2 text-muted"></i>Cadastrado em <?= format_date($usuario['criado_em']) ?></li>
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header"><i class="fas fa-key me-2 text-primary"></i>Permissões adicionais (<?= count($permissoesExtras) ?>)</div>
            <div class="card-body">
                <?php if (empty($permissoesExtras)): ?>
                    <p class="small text-muted mb-0">Nenhuma permissão extra além do perfil.</p>
                <?php else: ?>
                    <?php foreach ($permissoesExtras as $p): ?>
                        <span class="badge bg-light text-dark border mb-1" title="<?= e($p['descricao'] ?: $p['chave']) ?>"><?= e($p['chave']) ?></span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-clipboard-list me-2 text-primary"></i>Ações recentes (<?= count($logs) ?>)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Data</th><th>Ação</th><th>Tabela</th><th>Registro</th><th>Detalhes</th><th>IP</th></tr></thead>
                        <tbody>
                        <?php if (empty($logs)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">Nenhuma ação registrada.</td></tr>
                        <?php else: foreach ($logs as $l): ?>
                            <tr>
                                <td class="small text-nowrap"><?= format_datetime($l['criado_em']) ?></td>
                                <td><span class="badge bg-secondary-subtle text-secondary-emphasis"><?= e($l['acao']) ?></span></td>
                                <td class="small"><?= e($l['tabela_afetada'] ?: '-') ?></td>
                                <td class="small"><?= $l['registro_id'] !== null ? '#' . (int) $l['registro_id'] : '-' ?></td>
                                <td class="small"><?= e($l['detalhes'] ?: '-') ?></td>
                                <td class="small text-muted"><?= e($l['ip'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
