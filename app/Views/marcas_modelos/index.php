<?php
$podeGerenciar = $can('marcas_modelos.gerenciar');
?>
<ul class="nav nav-tabs mb-3" id="marcasModelosTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-marcas" data-bs-toggle="tab" data-bs-target="#pane-marcas" type="button" role="tab">
            <i class="fas fa-tags me-1"></i>Marcas
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-modelos" data-bs-toggle="tab" data-bs-target="#pane-modelos" type="button" role="tab">
            <i class="fas fa-list me-1"></i>Modelos
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="pane-marcas" role="tabpanel">
        <div class="row g-3">
            <?php if ($podeGerenciar): ?>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header"><i class="fas fa-circle-plus me-2 text-primary"></i>Cadastrar marca</div>
                        <div class="card-body">
                            <form method="POST" action="<?= url('marcas-modelos/marca/salvar') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="0">
                                <div class="mb-3">
                                    <label class="form-label required">Nome da marca</label>
                                    <input type="text" name="nome" class="form-control" required maxlength="100" placeholder="Ex.: Samsung">
                                </div>
                                <button class="btn btn-primary w-100"><i class="fas fa-floppy-disk me-1"></i> Salvar marca</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="<?= $podeGerenciar ? 'col-lg-8' : 'col-12' ?>">
                <div class="card">
                    <div class="card-header"><i class="fas fa-tags me-2 text-primary"></i>Marcas dos equipamentos</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover datatable mb-0">
                                <thead>
                                    <tr><th>Marca</th><th class="text-center">Modelos</th><th class="text-center">Equipamentos</th><?php if ($podeGerenciar): ?><th class="text-end">Ações</th><?php endif; ?></tr>
                                </thead>
                                <tbody>
                                <?php if (empty($marcas)): ?>
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Nenhuma marca cadastrada.</td></tr>
                                <?php else: foreach ($marcas as $m): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e($m['nome']) ?></td>
                                        <td class="text-center"><?= (int) $m['total_modelos'] ?></td>
                                        <td class="text-center"><?= (int) $m['total_equipamentos'] ?></td>
                                        <?php if ($podeGerenciar): ?>
                                            <td class="text-end text-nowrap">
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editMarca<?= (int) $m['id'] ?>" title="Editar"><i class="fas fa-pen"></i></button>
                                                <form method="POST" action="<?= url('marcas-modelos/marca/excluir/' . (int) $m['id']) ?>" class="d-inline" data-confirm="Excluir esta marca?">
                                                    <?= csrf_field() ?>
                                                    <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="pane-modelos" role="tabpanel">
        <div class="row g-3">
            <?php if ($podeGerenciar): ?>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header"><i class="fas fa-circle-plus me-2 text-primary"></i>Cadastrar modelo</div>
                        <div class="card-body">
                            <form method="POST" action="<?= url('marcas-modelos/modelo/salvar') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="0">
                                <div class="mb-3">
                                    <label class="form-label required">Nome do modelo</label>
                                    <input type="text" name="nome" class="form-control" required maxlength="120" placeholder="Ex.: UN55TU7000">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Marca</label>
                                    <select name="marca_id" class="form-select">
                                        <option value="">Selecione a marca</option>
                                        <?php foreach ($marcas as $m): ?>
                                            <option value="<?= (int) $m['id'] ?>"><?= e($m['nome']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Categoria</label>
                                    <select name="categoria_id" class="form-select">
                                        <option value="">Selecione a categoria</option>
                                        <?php foreach ($categorias as $cat): ?>
                                            <option value="<?= (int) $cat['id'] ?>"><?= e($cat['nome']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <button class="btn btn-primary w-100"><i class="fas fa-floppy-disk me-1"></i> Salvar modelo</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="<?= $podeGerenciar ? 'col-lg-8' : 'col-12' ?>">
                <div class="card">
                    <div class="card-header"><i class="fas fa-list me-2 text-primary"></i>Modelos dos equipamentos</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover datatable mb-0">
                                <thead>
                                    <tr><th>Modelo</th><th>Marca</th><th>Categoria</th><?php if ($podeGerenciar): ?><th class="text-end">Ações</th><?php endif; ?></tr>
                                </thead>
                                <tbody>
                                <?php if (empty($modelos)): ?>
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Nenhum modelo cadastrado.</td></tr>
                                <?php else: foreach ($modelos as $mo): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e($mo['nome']) ?></td>
                                        <td><?= e($mo['marca_nome'] ?? '-') ?></td>
                                        <td><?= e($mo['categoria_nome'] ?? '-') ?></td>
                                        <?php if ($podeGerenciar): ?>
                                            <td class="text-end text-nowrap">
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModelo<?= (int) $mo['id'] ?>" title="Editar"><i class="fas fa-pen"></i></button>
                                                <form method="POST" action="<?= url('marcas-modelos/modelo/excluir/' . (int) $mo['id']) ?>" class="d-inline" data-confirm="Excluir este modelo?">
                                                    <?= csrf_field() ?>
                                                    <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($podeGerenciar): ?>
    <?php foreach ($marcas as $m): ?>
        <div class="modal fade" id="editMarca<?= (int) $m['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <form class="modal-content" method="POST" action="<?= url('marcas-modelos/marca/salvar') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                    <div class="modal-header"><h5 class="modal-title">Editar marca</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label required">Nome da marca</label>
                            <input type="text" name="nome" class="form-control" value="<?= e($m['nome']) ?>" required maxlength="100">
                        </div>
                    </div>
                    <div class="modal-footer"><button class="btn btn-primary">Salvar</button></div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <?php foreach ($modelos as $mo): ?>
        <div class="modal fade" id="editModelo<?= (int) $mo['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <form class="modal-content" method="POST" action="<?= url('marcas-modelos/modelo/salvar') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $mo['id'] ?>">
                    <div class="modal-header"><h5 class="modal-title">Editar modelo</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label required">Nome do modelo</label>
                            <input type="text" name="nome" class="form-control" value="<?= e($mo['nome']) ?>" required maxlength="120">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Marca</label>
                            <select name="marca_id" class="form-select">
                                <option value="">Selecione a marca</option>
                                <?php foreach ($marcas as $m): ?>
                                    <option value="<?= (int) $m['id'] ?>" <?= (int) ($mo['marca_id'] ?? 0) === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Categoria</label>
                            <select name="categoria_id" class="form-select">
                                <option value="">Selecione a categoria</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= (int) $cat['id'] ?>" <?= (int) ($mo['categoria_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer"><button class="btn btn-primary">Salvar</button></div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
