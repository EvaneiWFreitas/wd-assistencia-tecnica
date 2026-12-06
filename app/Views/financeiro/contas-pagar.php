<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-arrow-up me-2 text-danger"></i>Contas a Pagar</span>
        <div class="d-flex gap-2">
            <span class="badge bg-danger-subtle text-danger-emphasis align-self-center">Pendente: <?= money($totalPendente) ?></span>
            <button class="btn btn-sm btn-danger" data-bs-toggle="collapse" data-bs-target="#formPagar"><i class="fas fa-plus me-1"></i> Nova conta</button>
        </div>
    </div>
    <div class="collapse" id="formPagar">
        <div class="card-body border-bottom bg-light">
            <form method="POST" action="<?= url('financeiro/contas-pagar/salvar') ?>" class="row g-2">
                <?= csrf_field() ?>
                <div class="col-md-4"><label class="form-label small">Descrição</label><input type="text" name="descricao" class="form-control" required></div>
                <div class="col-md-3"><label class="form-label small">Fornecedor</label>
                    <select name="fornecedor_id" class="form-select"><option value="">-</option><?php foreach ($fornecedores as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['nome']) ?></option><?php endforeach; ?></select>
                </div>
                <div class="col-md-2"><label class="form-label small">Categoria</label><input type="text" name="categoria" class="form-control" placeholder="Ex.: Peças"></div>
                <div class="col-md-1"><label class="form-label small">Valor</label><input type="text" name="valor" class="form-control" data-mask="money" required></div>
                <div class="col-md-1"><label class="form-label small">Venc.</label><input type="date" name="data_vencimento" class="form-control" value="<?= date('Y-m-d') ?>"></div>
                <div class="col-md-1 d-flex align-items-end"><button class="btn btn-danger w-100"><i class="fas fa-check"></i></button></div>
            </form>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead><tr><th>Descrição</th><th>Fornecedor</th><th>Vencimento</th><th class="text-end">Valor</th><th class="text-end">Pago</th><th>Status</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                <?php foreach ($contas as $c):
                    $restante = (float) $c['valor'] - (float) $c['valor_pago'];
                    $vencida = in_array($c['status'], ['pendente','parcial'], true) && $c['data_vencimento'] && $c['data_vencimento'] < date('Y-m-d');
                ?>
                    <tr>
                        <td><?= e($c['descricao']) ?><?= $c['categoria'] ? '<br><span class="small text-muted">' . e($c['categoria']) . '</span>' : '' ?></td>
                        <td class="small"><?= e($c['fornecedor_nome'] ?: '-') ?></td>
                        <td class="small"><?= format_date($c['data_vencimento']) ?><?= $vencida ? ' <span class="badge bg-danger">vencida</span>' : '' ?></td>
                        <td class="text-end"><?= money($c['valor']) ?></td>
                        <td class="text-end"><?= money($c['valor_pago']) ?></td>
                        <td><span class="badge bg-<?= $c['status'] === 'pago' ? 'success' : ($c['status'] === 'parcial' ? 'warning' : 'secondary') ?>"><?= e(ucfirst($c['status'])) ?></span></td>
                        <td class="text-end">
                            <?php if ($c['status'] !== 'pago'): ?>
                                <button class="btn btn-sm btn-outline-danger btn-baixar" data-action="<?= url('financeiro/contas-pagar/baixar/' . $c['id']) ?>" data-valor="<?= number_format($restante, 2, ',', '.') ?>" data-desc="<?= e($c['descricao']) ?>"><i class="fas fa-money-bill-wave me-1"></i> Pagar</button>
                            <?php else: ?>
                                <span class="text-success small"><i class="fas fa-check-circle"></i> <?= format_date($c['data_pagamento']) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBaixar" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="formBaixar" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header"><h5 class="modal-title">Registrar pagamento</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="small text-muted mb-2" id="baixarDesc"></p>
                <div class="mb-2"><label class="form-label">Valor pago</label><input type="text" name="valor_pago" id="baixarValor" class="form-control" data-mask="money" required></div>
                <div><label class="form-label">Data</label><input type="date" name="data_pagamento" class="form-control" value="<?= date('Y-m-d') ?>"></div>
            </div>
            <div class="modal-footer"><button class="btn btn-danger">Confirmar pagamento</button></div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalBaixar');
    if (!modalEl) return;
    var modal = new bootstrap.Modal(modalEl);
    document.querySelectorAll('.btn-baixar').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formBaixar').action = btn.dataset.action;
            document.getElementById('baixarValor').value = btn.dataset.valor;
            document.getElementById('baixarDesc').textContent = btn.dataset.desc;
            modal.show();
        });
    });
});
</script>
