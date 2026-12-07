<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-circle-plus me-2 text-primary"></i>Cadastrar defeito</div>
            <div class="card-body">
                <form method="POST" action="<?= url('defeitos/salvar') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="0">
                    <div class="mb-3">
                        <label class="form-label">Categoria</label>
                        <select name="categoria_id" class="form-select">
                            <option value="">Sem categoria</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= e($cat['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nova categoria (opcional)</label>
                        <input type="text" name="nova_categoria" class="form-control" placeholder="Ex.: Inverter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Descrição do defeito</label>
                        <input type="text" name="descricao" class="form-control" required placeholder="Ex.: Sem imagem">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Solução técnica sugerida</label>
                        <textarea name="solucao" class="form-control" rows="3" placeholder="Procedimento / peças envolvidas"></textarea>
                    </div>
                    <button class="btn btn-primary w-100"><i class="fas fa-floppy-disk me-1"></i> Salvar</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-bug me-2 text-primary"></i>Banco de defeitos</span>
                <form class="d-flex" method="GET" action="<?= url('defeitos') ?>">
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="Pesquisar..." value="<?= e($q) ?>">
                    <button class="btn btn-sm btn-outline-secondary ms-1"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover datatable mb-0">
                        <thead><tr><th>Categoria</th><th>Defeito</th><th>Solução</th><th class="text-end">Ações</th></tr></thead>
                        <tbody>
                        <?php if (empty($defeitos)): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">Nenhum defeito cadastrado.</td></tr>
                        <?php else: foreach ($defeitos as $d): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark"><?= e($d['categoria_nome'] ?? 'Sem categoria') ?></span></td>
                                <td class="fw-semibold"><?= e($d['descricao']) ?></td>
                                <td class="small text-muted"><?= e(mb_strimwidth($d['solucao'] ?? '-', 0, 60, '...')) ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= url('defeitos/ver/' . $d['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Visualizar"><i class="fas fa-eye"></i></a>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#edit<?= $d['id'] ?>" title="Editar"><i class="fas fa-pen"></i></button>
                                    <form method="POST" action="<?= url('defeitos/excluir/' . $d['id']) ?>" class="d-inline" data-confirm="Excluir este defeito?">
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
    </div>
</div>

<?php foreach ($defeitos as $d): ?>
<div class="modal fade" id="edit<?= $d['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= url('defeitos/salvar') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $d['id'] ?>">
            <div class="modal-header"><h5 class="modal-title">Editar defeito</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Categoria</label>
                    <select name="categoria_id" class="form-select">
                        <option value="">Sem categoria</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (int) $d['categoria_id'] === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Descrição</label><input type="text" name="descricao" class="form-control" value="<?= e($d['descricao']) ?>" required></div>
                <div class="mb-3"><label class="form-label">Solução</label><textarea name="solucao" class="form-control" rows="3"><?= e($d['solucao']) ?></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Salvar</button></div>
        </form>
    </div>
</div>
<?php endforeach; ?>
