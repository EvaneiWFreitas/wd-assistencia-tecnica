<?php
$empresaNome = setting('empresa_nome', 'W&D Assistência Técnica');
$empresaCnpj = setting('empresa_cnpj', '');
$empresaTel = setting('empresa_telefone', '');
$empresaEnd = trim(setting('empresa_endereco', '') . ' ' . setting('empresa_numero', ''));
$empresaCidade = setting('empresa_cidade', '');
$empresaUf = setting('empresa_estado', '');
$terms = setting('termos_garantia', '');
$compact = $compact ?? false;
?>
<div class="sheet <?= $compact ? 'compact' : '' ?>">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom:2px solid #111; padding-bottom:8px; margin-bottom:10px;">
        <div>
            <h2><?= e($empresaNome) ?></h2>
            <div class="small muted">
                <?php if ($empresaCnpj): ?>CNPJ: <?= e($empresaCnpj) ?><br><?php endif; ?>
                <?= e(trim($empresaEnd)) ?><?= $empresaCidade ? ' - ' . e($empresaCidade) . '/' . e($empresaUf) : '' ?><br>
                <?= $empresaTel ? 'Tel: ' . e($empresaTel) : '' ?>
            </div>
        </div>
        <div style="text-align:right">
            <h3>ORDEM DE SERVIÇO</h3>
            <div class="b" style="font-size:18px"><?= e($os['numero']) ?></div>
            <div class="small muted">Abertura: <?= format_datetime($os['data_abertura']) ?></div>
            <div class="small b">Status: <?= e(status_os_info($os['status'])['label']) ?></div>
        </div>
    </div>

    <div class="row">
        <div class="col box">
            <div class="tiny muted">CLIENTE</div>
            <div class="b"><?= e($os['cliente_nome']) ?></div>
            <div class="small"><?= e(format_document($os['cpf_cnpj'])) ?></div>
            <div class="small"><?= e(format_phone($os['telefone'])) ?> <?= $os['whatsapp'] ? '/ ' . e(format_phone($os['whatsapp'])) : '' ?></div>
            <?php if (!$compact): ?>
            <div class="small"><?= e(trim($os['endereco'] . ' ' . $os['numero'] . ' ' . $os['bairro'])) ?></div>
            <div class="small"><?= e($os['cidade']) ?><?= $os['estado'] ? '/' . e($os['estado']) : '' ?></div>
            <?php endif; ?>
        </div>
        <div class="col box">
            <div class="tiny muted">EQUIPAMENTO</div>
            <div class="b"><?= e($os['tipo_equipamento'] ?? '-') ?></div>
            <div class="small">Marca: <?= e($os['marca_nome'] ?? '-') ?> · Modelo: <?= e($os['modelo'] ?: '-') ?></div>
            <div class="small">Série: <?= e($os['numero_serie'] ?: '-') ?> · Cód: <?= e($os['equip_codigo'] ?? '-') ?></div>
            <div class="small">Técnico: <?= e($os['tecnico_nome'] ?: '-') ?></div>
        </div>
    </div>

    <div class="box" style="margin-top:8px">
        <div class="tiny muted">DEFEITO INFORMADO</div>
        <div class="small"><?= nl2br(e($os['defeito_informado'] ?: '-')) ?></div>
        <?php if (!$compact && $os['diagnostico']): ?>
            <div class="tiny muted" style="margin-top:6px">DIAGNÓSTICO TÉCNICO</div>
            <div class="small"><?= nl2br(e($os['diagnostico'])) ?></div>
        <?php endif; ?>
        <?php if ($os['acessorios_recebidos']): ?>
            <div class="tiny muted" style="margin-top:6px">ACESSÓRIOS RECEBIDOS</div>
            <div class="small"><?= e($os['acessorios_recebidos']) ?></div>
        <?php endif; ?>
    </div>

    <?php if (!empty($itens) && !$compact): ?>
    <table style="margin-top:10px" class="small">
        <thead><tr style="border-bottom:1px solid #333"><th style="text-align:left">Descrição</th><th>Qtd</th><th style="text-align:right">Unit.</th><th style="text-align:right">Total</th></tr></thead>
        <tbody>
        <?php foreach ($itens as $it): ?>
            <tr style="border-bottom:1px solid #eee">
                <td><?= e(($it['tipo'] === 'peca' ? '[Peça] ' : '[Serviço] ') . $it['descricao']) ?></td>
                <td style="text-align:center"><?= number_br($it['quantidade']) ?></td>
                <td style="text-align:right"><?= money($it['valor_unitario']) ?></td>
                <td style="text-align:right"><?= money($it['valor_total']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <table style="margin-top:10px" class="small">
        <tr><td>Mão de obra</td><td style="text-align:right"><?= money($os['valor_mao_obra']) ?></td></tr>
        <tr><td>Peças</td><td style="text-align:right"><?= money($os['valor_pecas']) ?></td></tr>
        <tr><td>Desconto</td><td style="text-align:right">- <?= money($os['desconto']) ?></td></tr>
        <tr style="border-top:2px solid #111; font-weight:bold; font-size:15px"><td>TOTAL</td><td style="text-align:right"><?= money($os['valor_total']) ?></td></tr>
    </table>

    <div class="small muted" style="margin-top:6px">
        Forma de pagamento: <?= e($os['forma_pagamento'] ?: '-') ?> · Garantia: <?= (int) $os['garantia_dias'] ?> dias
        <?= $os['prazo_estimado'] ? ' · Prazo estimado: ' . format_date($os['prazo_estimado']) : '' ?>
    </div>

    <?php if (!$compact): ?>
    <div class="box small" style="margin-top:10px">
        <div class="tiny muted">TERMOS DE GARANTIA</div>
        <?= nl2br(e($terms)) ?>
    </div>
    <div class="sign">
        <div>Assinatura do Cliente</div>
        <div>Assinatura do Técnico</div>
    </div>
    <?php else: ?>
    <div class="tiny" style="margin-top:8px">Obrigado pela confiança! Guarde esta via.</div>
    <?php endif; ?>
</div>
