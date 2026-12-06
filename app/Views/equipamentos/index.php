<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <span><i class="fas fa-tv me-2 text-primary"></i>Equipamentos</span>
        <div class="d-flex gap-2">
            <form class="d-flex" method="GET" action="<?= url('equipamentos') ?>">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Código, modelo, série, cliente..." value="<?= e($q) ?>" style="min-width:240px">
                <button class="btn btn-sm btn-outline-secondary ms-1"><i class="fas fa-search"></i></button>
            </form>
            <a href="<?= url('equipamentos/cadastro') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Novo</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead><tr>
                    <th>Código</th><th>Cliente</th><th>Categoria</th><th>Tipo</th><th>Marca / Modelo</th>
                    <th>Série</th><th>Poleg.</th><th class="text-end">Ações</th>
                </tr></thead>
                <tbody>
                <?php if (empty($equipamentos)): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">Nenhum equipamento cadastrado.</td></tr>
                <?php else: foreach ($equipamentos as $eq): ?>
                    <tr>
                        <td><span class="badge bg-light text-dark"><?= e($eq['codigo']) ?></span></td>
                        <td><a href="<?= url('clientes/ver/' . $eq['cliente_id']) ?>" class="text-decoration-none"><?= e($eq['cliente_nome']) ?></a></td>
                        <td><?= e($eq['categoria_nome'] ?? '-') ?></td>
                        <td><?= e($eq['tipo_equipamento'] ?: '-') ?></td>
                        <td><?= e(trim(($eq['marca_nome'] ?? '') . ' ' . ($eq['modelo'] ?? ''))) ?: '-' ?></td>
                        <td class="small"><?= e($eq['numero_serie'] ?: '-') ?></td>
                        <td><?= $eq['polegadas'] ? number_br($eq['polegadas'], 0) . '"' : '-' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('equipamentos/ver/' . $eq['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                            <a href="<?= url('equipamentos/editar/' . $eq['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
                            <form method="POST" action="<?= url('equipamentos/excluir/' . $eq['id']) ?>" class="d-inline" data-confirm="Excluir o equipamento <?= e($eq['codigo']) ?>?">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
