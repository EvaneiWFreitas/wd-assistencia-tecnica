<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-user-gear me-2 text-primary"></i>Usuários</span>
        <div class="d-flex gap-2">
            <a href="<?= url('auditoria') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-clipboard-list me-1"></i> Auditoria</a>
            <a href="<?= url('usuarios/cadastro') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Novo usuário</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Técnico</th><th>Último acesso</th><th>Status</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($u['nome']) ?></td>
                        <td class="small"><?= e($u['email']) ?></td>
                        <td><span class="badge bg-<?= $u['perfil_slug'] === 'super_admin' ? 'dark' : 'primary-subtle text-primary-emphasis' ?>"><?= e($u['perfil_nome']) ?></span></td>
                        <td class="small"><?= e($u['tecnico_nome'] ?: '-') ?></td>
                        <td class="small"><?= $u['ultimo_acesso'] ? format_datetime($u['ultimo_acesso']) : 'Nunca' ?></td>
                        <td><span class="badge bg-<?= $u['status'] ? 'success' : 'secondary' ?>"><?= $u['status'] ? 'Ativo' : 'Inativo' ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('usuarios/ver/' . $u['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Ver"><i class="fas fa-eye"></i></a>
                            <a href="<?= url('usuarios/editar/' . $u['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
                            <form method="POST" action="<?= url('usuarios/excluir/' . $u['id']) ?>" class="d-inline" data-confirm="Excluir este usuário?">
                                <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
