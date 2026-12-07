<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h5 class="mb-0"><i class="fas fa-bug me-2 text-primary"></i>Detalhes do defeito #<?= (int) $defeito['id'] ?></h5>
        <div class="text-muted small">Visualização completa do registro cadastrado no banco de defeitos.</div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('defeitos') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Voltar</a>
        <?php if ($can('defeitos.gerenciar')): ?>
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editDefeitoShow"><i class="fas fa-pen me-1"></i> Editar</button>
            <form method="POST" action="<?= url('defeitos/excluir/' . $defeito['id']) ?>" class="d-inline" data-confirm="Excluir este defeito?">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash me-1"></i> Excluir</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-circle-info me-2 text-primary"></i>Dados do defeito</span>
                <span class="badge bg-light text-dark"><?= e($defeito['categoria_nome'] ?: 'Sem categoria') ?></span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted small text-uppercase fw-bold">Código / ID</div>
                    <div class="fw-semibold">#<?= (int) $defeito['id'] ?></div>
                </div>
                <div class="mb-3">
                    <div class="text-muted small text-uppercase fw-bold">Categoria</div>
                    <div><?= e($defeito['categoria_nome'] ?: 'Sem categoria') ?></div>
                </div>
                <div class="mb-3">
                    <div class="text-muted small text-uppercase fw-bold">Descrição do defeito</div>
                    <div class="fw-semibold fs-6"><?= e($defeito['descricao']) ?></div>
                </div>
                <div class="mb-3">
                    <div class="text-muted small text-uppercase fw-bold">Solução técnica sugerida</div>
                    <div class="border rounded p-3 bg-body-tertiary small">
                        <?= trim((string) ($defeito['solucao'] ?? '')) !== '' ? nl2br(e($defeito['solucao'])) : '<span class="text-muted">Nenhuma solução técnica cadastrada.</span>' ?>
                    </div>
                </div>
                <div>
                    <div class="text-muted small text-uppercase fw-bold">Cadastrado em</div>
                    <div class="small"><i class="fas fa-calendar-plus me-1 text-muted"></i><?= format_datetime($defeito['criado_em'] ?? null) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-file-lines me-2 text-primary"></i>Ordens de Serviço relacionadas (<?= count($ordens) ?>)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nº</th>
                                <th>Cliente</th>
                                <th>Abertura</th>
                                <th>Defeito na OS</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($ordens)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Nenhuma ordem de serviço relacionada encontrada.</td></tr>
                        <?php else: foreach ($ordens as $o): $info = status_os_info($o['status']); ?>
                            <tr>
                                <td><a href="<?= url('os/ver/' . $o['id']) ?>"><?= e($o['numero']) ?></a></td>
                                <td><?= e($o['cliente_nome']) ?></td>
                                <td class="text-nowrap"><?= format_date($o['data_abertura']) ?></td>
                                <td class="small text-muted"><?= e(mb_strimwidth($o['defeito_constatado'] ?: ($o['defeito_informado'] ?? '-'), 0, 45, '...')) ?></td>
                                <td><span class="badge bg-<?= $info['color'] ?> badge-status"><?= e($info['label']) ?></span></td>
                                <td class="text-end text-nowrap"><?= money($o['valor_total']) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($can('defeitos.gerenciar')): ?>
<div class="modal fade" id="editDefeitoShow" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= url('defeitos/salvar') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $defeito['id'] ?>">
            <input type="hidden" name="return_to" value="show">
            <div class="modal-header">
                <h5 class="modal-title">Editar defeito</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Categoria</label>
                    <select name="categoria_id" class="form-select">
                        <option value="">Sem categoria</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (int) $defeito['categoria_id'] === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nova categoria (opcional)</label>
                    <input type="text" name="nova_categoria" class="form-control" placeholder="Ex.: Inverter">
                </div>
                <div class="mb-3">
                    <label class="form-label required">Descrição do defeito</label>
                    <input type="text" name="descricao" class="form-control" value="<?= e($defeito['descricao']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Solução técnica sugerida</label>
                    <textarea name="solucao" class="form-control" rows="4"><?= e($defeito['solucao'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary">Salvar</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
