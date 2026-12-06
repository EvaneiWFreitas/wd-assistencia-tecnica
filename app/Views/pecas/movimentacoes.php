<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-right-left me-2 text-primary"></i>Nova movimentação</div>
            <div class="card-body">
                <form method="POST" action="<?= url('pecas/movimentar') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label required">Peça</label>
                        <select name="peca_id" class="form-select" required>
                            <option value="">Selecione</option>
                            <?php foreach ($pecas as $p): ?><option value="<?= $p['id'] ?>" <?= $pecaId == $p['id'] ? 'selected' : '' ?>><?= e($p['codigo'] . ' - ' . $p['descricao'] . ' (' . number_br($p['quantidade']) . ')') ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label required">Tipo</label>
                        <select name="tipo" class="form-select" required>
                            <option value="entrada">Entrada</option>
                            <option value="saida">Saída</option>
                            <option value="ajuste">Ajuste (define saldo)</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label">Quantidade</label><input type="text" name="quantidade" class="form-control" value="1" data-mask="money" required></div>
                        <div class="col-6"><label class="form-label">Valor unit.</label><input type="text" name="valor_unitario" class="form-control" data-mask="money"></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Motivo</label><input type="text" name="motivo" class="form-control"></div>
                    <button class="btn btn-primary w-100"><i class="fas fa-check me-1"></i> Registrar</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2 text-primary"></i>Histórico de movimentações</span>
                <form method="GET" action="<?= url('pecas/movimentacoes') ?>" class="d-flex gap-2">
                    <select name="peca" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todas as peças</option>
                        <?php foreach ($pecas as $p): ?><option value="<?= $p['id'] ?>" <?= $pecaId == $p['id'] ? 'selected' : '' ?>><?= e($p['codigo'] . ' - ' . $p['descricao']) ?></option><?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Data</th><th>Peça</th><th>Tipo</th><th class="text-center">Qtd</th><th class="text-end">Valor</th><th>Motivo</th><th>Usuário</th></tr></thead>
                        <tbody>
                        <?php if (empty($movimentacoes)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-3">Nenhuma movimentação.</td></tr>
                        <?php else: foreach ($movimentacoes as $m):
                            $colors = ['entrada' => 'success', 'saida' => 'danger', 'devolucao' => 'info', 'ajuste' => 'warning']; ?>
                            <tr>
                                <td class="small text-nowrap"><?= format_datetime($m['criado_em']) ?></td>
                                <td class="small"><?= e($m['descricao']) ?></td>
                                <td><span class="badge bg-<?= $colors[$m['tipo']] ?? 'secondary' ?>"><?= e(ucfirst($m['tipo'])) ?></span></td>
                                <td class="text-center"><?= number_br($m['quantidade']) ?></td>
                                <td class="text-end"><?= money($m['valor_unitario']) ?></td>
                                <td class="small"><?= e($m['motivo'] ?: '-') ?></td>
                                <td class="small"><?= e($m['usuario_nome'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
