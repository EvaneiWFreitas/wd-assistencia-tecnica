<?php
$val = fn($k, $d = '') => old($k, $os[$k] ?? $d);
$statusList = status_os_list();
$statusAtual = old('status', $os['status'] ?? 'aberta');
$selectedCliente = (int) old('cliente_id', $equipamentoSelecionado ? $clienteSelecionado : ($os['cliente_id'] ?? $clienteSelecionado));
$selectedEquip = (int) old('equipamento_id', $os['equipamento_id'] ?? $equipamentoSelecionado);
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-file-circle-plus me-2 text-primary"></i><?= $os ? 'Editar OS ' . e($os['numero']) : 'Nova ordem de serviço' ?></span>
        <?php if ($os): ?><span class="badge bg-<?= status_os_info($os['status'])['color'] ?>"><?= e(status_os_info($os['status'])['label']) ?></span><?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('os/salvar') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($os['id'] ?? 0) ?>">

            <h6 class="text-uppercase text-muted small fw-bold mb-3"><i class="fas fa-users me-1"></i> Cliente e equipamento</h6>
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Nº OS</label>
                    <input type="text" class="form-control" value="<?= e($nextNumero) ?>" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Cliente</label>
                    <select name="cliente_id" id="os_cliente" class="form-select" required>
                        <option value="">Selecione o cliente</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $selectedCliente === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['codigo'] . ' - ' . $c['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Equipamento</label>
                    <select name="equipamento_id" id="os_equipamento" class="form-select" required>
                        <option value="">Selecione o equipamento</option>
                        <?php foreach ($equipamentos as $eq): ?>
                            <option value="<?= $eq['id'] ?>" <?= $selectedEquip === (int) $eq['id'] ? 'selected' : '' ?>><?= e($eq['codigo'] . ' - ' . ($eq['tipo_equipamento'] ?? '') . ' ' . ($eq['modelo'] ?? '')) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Técnico</label>
                    <select name="tecnico_id" class="form-select">
                        <option value="">Não atribuído</option>
                        <?php foreach ($tecnicos as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= (int) $val('tecnico_id') === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <h6 class="text-uppercase text-muted small fw-bold mt-4 mb-3"><i class="fas fa-bug me-1"></i> Defeito e diagnóstico</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">Defeito informado pelo cliente</label>
                    <textarea name="defeito_informado" class="form-control" rows="2" required><?= e($val('defeito_informado')) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Defeito constatado pelo técnico</label>
                    <textarea name="defeito_constatado" class="form-control" rows="2"><?= e($val('defeito_constatado')) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Diagnóstico técnico</label>
                    <textarea name="diagnostico" class="form-control" rows="2"><?= e($val('diagnostico')) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Procedimento de reparo</label>
                    <textarea name="procedimento_reparo" class="form-control" rows="2"><?= e($val('procedimento_reparo')) ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Acessórios recebidos</label>
                    <input type="text" name="acessorios_recebidos" class="form-control" value="<?= e($val('acessorios_recebidos')) ?>" placeholder="Controle, cabo, base...">
                </div>
            </div>

            <h6 class="text-uppercase text-muted small fw-bold mt-4 mb-3"><i class="fas fa-sack-dollar me-1"></i> Valores e prazos</h6>
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Mão de obra (R$)</label><input type="text" name="valor_mao_obra" class="form-control" value="<?= e($val('valor_mao_obra', '0,00')) ?>" data-mask="money"></div>
                <div class="col-md-3"><label class="form-label">Desconto (R$)</label><input type="text" name="desconto" class="form-control" value="<?= e($val('desconto', '0,00')) ?>" data-mask="money"></div>
                <div class="col-md-3"><label class="form-label">Forma de pagamento</label>
                    <select name="forma_pagamento" class="form-select">
                        <?php foreach (['' => 'Selecione', 'Dinheiro' => 'Dinheiro', 'PIX' => 'PIX', 'Cartão de Débito' => 'Cartão de Débito', 'Cartão de Crédito' => 'Cartão de Crédito', 'Boleto' => 'Boleto', 'Transferência' => 'Transferência'] as $v => $lbl): ?>
                            <option value="<?= $v ?>" <?= $val('forma_pagamento') === $v ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Garantia (dias)</label><input type="number" name="garantia_dias" class="form-control" value="<?= e($val('garantia_dias', 90)) ?>" min="0"></div>
                <div class="col-md-3"><label class="form-label">Prioridade</label>
                    <select name="prioridade" class="form-select">
                        <?php foreach (['baixa' => 'Baixa', 'normal' => 'Normal', 'alta' => 'Alta', 'urgente' => 'Urgente'] as $v => $lbl): ?>
                            <option value="<?= $v ?>" <?= $val('prioridade', 'normal') === $v ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Prazo estimado</label><input type="date" name="prazo_estimado" class="form-control" value="<?= e($val('prazo_estimado')) ?>"></div>
                <div class="col-md-3"><label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach ($statusList as $v => $lbl): ?>
                            <option value="<?= $v ?>" <?= $statusAtual === $v ? 'selected' : '' ?>><?= e($lbl[0]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label class="form-label">Condições de entrada</label>
                    <textarea name="condicoes_entrada" class="form-control" rows="2"><?= e($val('condicoes_entrada', setting('termos_recebimento', ''))) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Observações</label>
                    <textarea name="observacoes" class="form-control" rows="2"><?= e($val('observacoes')) ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Salvar OS</button>
                <a href="<?= url('os') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
