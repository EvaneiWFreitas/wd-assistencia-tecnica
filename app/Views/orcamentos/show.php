<?php
$colors = ['pendente' => 'warning', 'aprovado' => 'success', 'recusado' => 'danger', 'cancelado' => 'secondary'];
?>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-file-invoice-dollar me-2 text-primary"></i>Orçamento <?= e($orcamento['numero']) ?></span>
                <span class="badge bg-<?= $colors[$orcamento['status']] ?? 'secondary' ?>"><?= e(ucfirst($orcamento['status'])) ?></span>
            </div>
            <div class="card-body">
                <div class="row g-2 small mb-3">
                    <div class="col-md-6"><span class="text-muted">Cliente:</span> <strong><?= e($orcamento['cliente_nome']) ?></strong></div>
                    <div class="col-md-6"><span class="text-muted">OS:</span> <?= $orcamento['os_numero'] ? e($orcamento['os_numero']) : '-' ?></div>
                    <div class="col-md-6"><span class="text-muted">Validade:</span> <?= format_date($orcamento['validade']) ?></div>
                    <div class="col-md-6"><span class="text-muted">Criado em:</span> <?= format_datetime($orcamento['criado_em']) ?></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead><tr><th>Descrição</th><th class="text-center">Qtd</th><th class="text-end">Unit.</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        <?php if (empty($itens)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Sem itens.</td></tr>
                        <?php else: foreach ($itens as $it): ?>
                            <tr><td><?= e($it['descricao']) ?></td><td class="text-center"><?= number_br($it['quantidade']) ?></td><td class="text-end"><?= money($it['valor_unitario']) ?></td><td class="text-end"><?= money($it['valor_total']) ?></td></tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end">
                    <div style="min-width:260px">
                        <div class="d-flex justify-content-between small"><span class="text-muted">Mão de obra</span><span><?= money($orcamento['valor_mao_obra']) ?></span></div>
                        <div class="d-flex justify-content-between small"><span class="text-muted">Peças</span><span><?= money($orcamento['valor_pecas']) ?></span></div>
                        <div class="d-flex justify-content-between small"><span class="text-muted">Desconto</span><span>- <?= money($orcamento['desconto']) ?></span></div>
                        <div class="d-flex justify-content-between fs-5 fw-bold border-top mt-2 pt-2"><span>Total</span><span class="text-primary"><?= money($orcamento['valor_total']) ?></span></div>
                    </div>
                </div>
                <?php if ($orcamento['observacoes']): ?><p class="small text-muted mt-3 mb-0"><?= nl2br(e($orcamento['observacoes'])) ?></p><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-gavel me-2 text-primary"></i>Aprovação</div>
            <div class="card-body d-grid gap-2">
                <?php if ($orcamento['status'] !== 'aprovado'): ?>
                    <form method="POST" action="<?= url('orcamentos/status/' . $orcamento['id']) ?>">
                        <?= csrf_field() ?><input type="hidden" name="status" value="aprovado">
                        <button class="btn btn-success w-100"><i class="fas fa-check me-1"></i> Aprovar orçamento</button>
                    </form>
                <?php endif; ?>
                <?php if ($orcamento['status'] !== 'recusado'): ?>
                    <form method="POST" action="<?= url('orcamentos/status/' . $orcamento['id']) ?>" data-confirm="Marcar orçamento como recusado?">
                        <?= csrf_field() ?><input type="hidden" name="status" value="recusado">
                        <button class="btn btn-outline-danger w-100"><i class="fas fa-xmark me-1"></i> Recusar</button>
                    </form>
                <?php endif; ?>
                <a href="<?= url('orcamentos/imprimir/' . $orcamento['id']) ?>" target="_blank" class="btn btn-outline-dark"><i class="fas fa-print me-1"></i> Imprimir / PDF</a>
                <a href="<?= url('orcamentos') ?>" class="btn btn-light">Voltar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="fas fa-circle-info me-2 text-primary"></i>Informações</div>
            <div class="card-body small">
                <?php if ($orcamento['data_aprovacao']): ?><div class="mb-2"><span class="text-muted">Aprovação:</span> <?= format_datetime($orcamento['data_aprovacao']) ?></div><?php endif; ?>
                <div><span class="text-muted">Cliente:</span> <?= e($orcamento['cliente_nome']) ?></div>
                <div class="mt-2"><?= e(trim($orcamento['endereco'] . ' ' . $orcamento['numero'])) ?></div>
                <div><?= e($orcamento['cidade']) ?><?= $orcamento['estado'] ? '/' . e($orcamento['estado']) : '' ?></div>
                <div><?= e(format_phone($orcamento['telefone'])) ?></div>
            </div>
        </div>
    </div>
</div>
