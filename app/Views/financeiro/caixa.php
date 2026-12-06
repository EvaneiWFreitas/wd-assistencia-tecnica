<div class="row g-3">
    <div class="col-lg-5">
        <?php if ($caixa): ?>
            <div class="card border-success mb-3">
                <div class="card-header bg-success-subtle d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-cash-register me-2"></i>Caixa aberto</span>
                    <span class="small text-muted"><?= format_datetime($caixa['data_abertura']) ?></span>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Valor de abertura</span><span><?= money($caixa['valor_abertura']) ?></span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted text-success">Entradas</span><span class="text-success">+ <?= money($entradas) ?></span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted text-danger">Saídas</span><span class="text-danger">- <?= money($saidas) ?></span></div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5 fw-bold"><span>Saldo do sistema</span><span class="text-primary"><?= money($saldo) ?></span></div>

                    <form method="POST" action="<?= url('financeiro/caixa/movimentar') ?>" class="row g-2 mt-3">
                        <?= csrf_field() ?>
                        <div class="col-4"><select name="tipo" class="form-select"><option value="entrada">Entrada</option><option value="saida">Saída</option></select></div>
                        <div class="col-4"><input type="text" name="valor" class="form-control" data-mask="money" placeholder="Valor" required></div>
                        <div class="col-4"><button class="btn btn-outline-primary w-100">Lançar</button></div>
                        <div class="col-12"><input type="text" name="descricao" class="form-control" placeholder="Descrição do lançamento"></div>
                    </form>

                    <hr>
                    <form method="POST" action="<?= url('financeiro/caixa/fechar') ?>" data-confirm="Fechar o caixa?">
                        <?= csrf_field() ?>
                        <div class="row g-2">
                            <div class="col-7"><input type="text" name="valor_fechamento" class="form-control" data-mask="money" placeholder="Valor em dinheiro (conferência)"></div>
                            <div class="col-5"><button class="btn btn-danger w-100"><i class="fas fa-lock me-1"></i> Fechar</button></div>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="card mb-3">
                <div class="card-header"><i class="fas fa-lock-open me-2 text-primary"></i>Abrir caixa</div>
                <div class="card-body">
                    <p class="text-muted small">Nenhum caixa aberto no momento.</p>
                    <form method="POST" action="<?= url('financeiro/caixa/abrir') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-2"><label class="form-label">Valor de abertura (fundo de troco)</label><input type="text" name="valor_abertura" class="form-control" data-mask="money" value="0,00"></div>
                        <div class="mb-3"><label class="form-label">Observações</label><input type="text" name="observacoes" class="form-control"></div>
                        <button class="btn btn-success w-100"><i class="fas fa-lock-open me-1"></i> Abrir caixa</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-lg-7">
        <?php if ($caixa): ?>
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-list me-2 text-primary"></i>Movimentações do caixa</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Hora</th><th>Descrição</th><th>Tipo</th><th class="text-end">Valor</th></tr></thead>
                        <tbody>
                        <?php if (empty($movs)): ?><tr><td colspan="4" class="text-center text-muted py-3">Nenhuma movimentação.</td></tr><?php endif; ?>
                        <?php foreach ($movs as $m): ?>
                            <tr>
                                <td class="small"><?= format_datetime($m['criado_em']) ?></td>
                                <td class="small"><?= e($m['descricao'] ?: '-') ?></td>
                                <td><span class="badge bg-<?= $m['tipo'] === 'entrada' ? 'success' : 'danger' ?>"><?= e(ucfirst($m['tipo'])) ?></span></td>
                                <td class="text-end"><?= money($m['valor']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="card">
            <div class="card-header"><i class="fas fa-clock-rotate-left me-2 text-primary"></i>Caixas fechados</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Abertura</th><th>Fechamento</th><th class="text-end">Saldo sistema</th><th class="text-end">Conferência</th><th>Operador</th></tr></thead>
                        <tbody>
                        <?php if (empty($historico)): ?><tr><td colspan="5" class="text-center text-muted py-3">Nenhum caixa fechado.</td></tr><?php endif; ?>
                        <?php foreach ($historico as $h): ?>
                            <tr>
                                <td class="small"><?= format_datetime($h['data_abertura']) ?></td>
                                <td class="small"><?= format_datetime($h['data_fechamento']) ?></td>
                                <td class="text-end"><?= money($h['saldo_sistema']) ?></td>
                                <td class="text-end"><?= money($h['valor_fechamento']) ?></td>
                                <td class="small"><?= e($h['usuario_fechou'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
