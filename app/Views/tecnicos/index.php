<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-screwdriver-wrench me-2 text-primary"></i>Técnicos</span>
        <a href="<?= url('tecnicos/cadastro') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Novo técnico</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead><tr><th>Nome</th><th>Especialidade</th><th>Contato</th><th>Situação</th><th class="text-center">OS</th><th class="text-center">Entregues</th><th class="text-end">Faturado</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                <?php foreach ($tecnicos as $t): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($t['nome']) ?></td>
                        <td class="small"><?= e($t['especialidade'] ?: '-') ?></td>
                        <td class="small"><?= e($t['telefone'] ? format_phone($t['telefone']) : '-') ?></td>
                        <td><span class="badge bg-<?= $t['situacao'] === 'ativo' ? 'success' : 'secondary' ?>"><?= e(ucfirst($t['situacao'])) ?></span></td>
                        <td class="text-center"><?= (int) $t['total_os'] ?></td>
                        <td class="text-center"><?= (int) $t['total_entregues'] ?></td>
                        <td class="text-end"><?= money($t['total_valor']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('tecnicos/ver/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Ver"><i class="fas fa-eye"></i></a>
                            <a href="<?= url('tecnicos/editar/' . $t['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
                            <form method="POST" action="<?= url('tecnicos/excluir/' . $t['id']) ?>" class="d-inline" data-confirm="Excluir este técnico?">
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
