<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card stat-card"><div class="card-body"><div class="text-muted small">Itens cadastrados</div><div class="fs-3 fw-bold"><?= $totalItens ?></div></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card"><div class="card-body"><div class="text-muted small">Estoque baixo/zerado</div><div class="fs-3 fw-bold text-danger"><?= $totalBaixo ?></div></div></div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card stat-card"><div class="card-body"><div class="text-muted small">Valor do estoque (custo)</div><div class="fs-3 fw-bold text-success"><?= money($valorEstoque) ?></div></div></div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="fas fa-boxes-stacked me-2 text-primary"></i>Peças e Estoque</span>
        <div class="d-flex gap-2">
            <a href="<?= url('pecas/movimentacoes') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-right-left me-1"></i> Movimentações</a>
            <a href="<?= url('pecas/cadastro') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Nova peça</a>
        </div>
    </div>
    <div class="card-body">
        <form class="row g-2 mb-3" method="GET" action="<?= url('pecas') ?>">
            <div class="col-md-4"><input type="text" name="q" class="form-control" placeholder="Buscar por descrição ou código" value="<?= e($q) ?>"></div>
            <div class="col-md-3">
                <select name="categoria" class="form-select">
                    <option value="">Todas as categorias</option>
                    <?php foreach ($categorias as $c): ?><option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="filtro" class="form-select">
                    <option value="">Filtro de estoque</option>
                    <option value="baixo" <?= $filtro === 'baixo' ? 'selected' : '' ?>>Estoque baixo</option>
                    <option value="zerado" <?= $filtro === 'zerado' ? 'selected' : '' ?>>Sem estoque</option>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="fas fa-filter me-1"></i> Filtrar</button></div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>Código</th><th>Descrição</th><th>Categoria</th><th>Marca</th><th class="text-center">Estoque</th><th class="text-end">Custo</th><th class="text-end">Venda</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                <?php foreach ($pecas as $p): $baixo = (float) $p['quantidade'] <= (float) $p['estoque_minimo']; ?>
                    <tr>
                        <td><span class="text-muted small"><?= e($p['codigo']) ?></span></td>
                        <td class="fw-semibold"><?= e($p['descricao']) ?></td>
                        <td class="small"><?= e($p['categoria_nome'] ?: '-') ?></td>
                        <td class="small"><?= e($p['marca_nome'] ?: '-') ?></td>
                        <td class="text-center">
                            <span class="badge bg-<?= (float) $p['quantidade'] <= 0 ? 'danger' : ($baixo ? 'warning' : 'success') ?>"><?= number_br($p['quantidade']) ?></span>
                        </td>
                        <td class="text-end"><?= money($p['custo_aquisicao']) ?></td>
                        <td class="text-end"><?= money($p['preco_venda']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('pecas/editar/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
                            <form method="POST" action="<?= url('pecas/excluir/' . $p['id']) ?>" class="d-inline" data-confirm="Excluir esta peça?">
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
