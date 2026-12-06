<?php
$empresaNome = setting('empresa_nome', 'W&D Assistência Técnica');
$empresaCnpj = setting('empresa_cnpj', '');
$empresaTel = setting('empresa_telefone', '');
?>
<div class="sheet">
    <div style="display:flex; justify-content:space-between; border-bottom:2px solid #111; padding-bottom:8px; margin-bottom:10px;">
        <div>
            <h2><?= e($empresaNome) ?></h2>
            <div class="small muted"><?= $empresaCnpj ? 'CNPJ: ' . e($empresaCnpj) : '' ?> <?= $empresaTel ? ' · Tel: ' . e($empresaTel) : '' ?></div>
        </div>
        <div style="text-align:right">
            <h3>ORÇAMENTO</h3>
            <div class="b" style="font-size:18px"><?= e($orcamento['numero']) ?></div>
            <div class="small muted">Validade: <?= format_date($orcamento['validade']) ?></div>
        </div>
    </div>
    <div class="box" style="margin-bottom:10px">
        <div class="tiny muted">CLIENTE</div>
        <div class="b"><?= e($orcamento['cliente_nome']) ?></div>
        <div class="small"><?= e(format_document($orcamento['cpf_cnpj'])) ?> · <?= e(format_phone($orcamento['telefone'])) ?></div>
        <div class="small"><?= e(trim($orcamento['endereco'] . ' ' . $orcamento['numero'])) ?> <?= e($orcamento['cidade']) ?><?= $orcamento['estado'] ? '/' . e($orcamento['estado']) : '' ?></div>
    </div>
    <table class="small">
        <thead><tr style="border-bottom:1px solid #333"><th style="text-align:left">Descrição</th><th>Qtd</th><th style="text-align:right">Unit.</th><th style="text-align:right">Total</th></tr></thead>
        <tbody>
        <?php foreach ($itens as $it): ?>
            <tr style="border-bottom:1px solid #eee"><td><?= e($it['descricao']) ?></td><td style="text-align:center"><?= number_br($it['quantidade']) ?></td><td style="text-align:right"><?= money($it['valor_unitario']) ?></td><td style="text-align:right"><?= money($it['valor_total']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <table style="margin-top:10px" class="small">
        <tr><td>Mão de obra</td><td style="text-align:right"><?= money($orcamento['valor_mao_obra']) ?></td></tr>
        <tr><td>Peças</td><td style="text-align:right"><?= money($orcamento['valor_pecas']) ?></td></tr>
        <tr><td>Desconto</td><td style="text-align:right">- <?= money($orcamento['desconto']) ?></td></tr>
        <tr style="border-top:2px solid #111; font-weight:bold; font-size:15px"><td>TOTAL</td><td style="text-align:right"><?= money($orcamento['valor_total']) ?></td></tr>
    </table>
    <?php if ($orcamento['observacoes']): ?><div class="box small" style="margin-top:10px"><?= nl2br(e($orcamento['observacoes'])) ?></div><?php endif; ?>
    <div class="sign"><div>Assinatura do Cliente</div><div>Responsável Técnico</div></div>
</div>
