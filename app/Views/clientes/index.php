<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <span><i class="fas fa-users me-2 text-primary"></i>Clientes cadastrados</span>
        <div class="d-flex gap-2">
            <form class="d-flex" method="GET" action="<?= url('clientes') ?>">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Nome, CPF/CNPJ, telefone..." value="<?= e($q) ?>" style="min-width:240px">
                <button class="btn btn-sm btn-outline-secondary ms-1"><i class="fas fa-search"></i></button>
            </form>
            <a href="<?= url('clientes/cadastro') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Novo</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead>
                    <tr>
                        <th>Código</th><th>Nome / Razão Social</th><th>CPF/CNPJ</th>
                        <th>Contato</th><th class="text-center">Equip.</th><th class="text-center">OS</th><th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($clientes)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">Nenhum cliente cadastrado.</td></tr>
                <?php else: foreach ($clientes as $c): ?>
                    <tr>
                        <td><span class="badge bg-light text-dark"><?= e($c['codigo']) ?></span></td>
                        <td>
                            <a href="<?= url('clientes/ver/' . $c['id']) ?>" class="fw-semibold text-decoration-none"><?= e($c['nome']) ?></a>
                            <div class="small text-muted"><?= e($c['cidade'] ? $c['cidade'] . '/' . $c['estado'] : '') ?></div>
                        </td>
                        <td><?= e(format_document($c['cpf_cnpj'])) ?></td>
                        <td class="small">
                            <?= $c['telefone'] ? '<i class="fas fa-phone me-1 text-muted"></i>' . e(format_phone($c['telefone'])) . '<br>' : '' ?>
                            <?= $c['email'] ? '<i class="fas fa-envelope me-1 text-muted"></i>' . e($c['email']) : '' ?>
                        </td>
                        <td class="text-center"><span class="badge bg-info-subtle text-info-emphasis"><?= (int) $c['total_equipamentos'] ?></span></td>
                        <td class="text-center"><span class="badge bg-primary-subtle text-primary-emphasis"><?= (int) $c['total_os'] ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('clientes/ver/' . $c['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Ver"><i class="fas fa-eye"></i></a>
                            <a href="<?= url('clientes/editar/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary" title="Editar"><i class="fas fa-pen"></i></a>
                            <form method="POST" action="<?= url('clientes/excluir/' . $c['id']) ?>" class="d-inline" data-confirm="Excluir o cliente <?= e($c['nome']) ?>?">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
