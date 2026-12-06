<?php
$info = status_os_info($os['status']);
$pecasItens = array_filter($itens, fn($i) => $i['tipo'] === 'peca');
$servItens = array_filter($itens, fn($i) => $i['tipo'] === 'servico');
?>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <span class="fw-bold">OS <?= e($os['numero']) ?></span>
                    <span class="badge bg-<?= $info['color'] ?> badge-status ms-2"><?= e($info['label']) ?></span>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= url('os/editar/' . $os['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen me-1"></i> Editar</a>
                    <a href="<?= url('os/imprimir/' . $os['id']) ?>" target="_blank" class="btn btn-sm btn-outline-dark"><i class="fas fa-print me-1"></i> Imprimir</a>
                    <a href="<?= url('os/imprimir/' . $os['id'] . '?formato=termica') ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-receipt me-1"></i> Térmica</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Cliente</div>
                        <div><a href="<?= url('clientes/ver/' . $os['cliente_id']) ?>" class="fw-semibold text-decoration-none"><?= e($os['cliente_nome']) ?></a></div>
                        <div class="small text-muted"><?= e(format_document($os['cpf_cnpj'])) ?> · <?= e(format_phone($os['telefone'])) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Equipamento</div>
                        <div class="fw-semibold"><?= e($os['tipo_equipamento'] ?? '-') ?> <?= e($os['marca_nome'] ?? '') ?></div>
                        <div class="small text-muted"><?= e($os['equip_codigo'] ?? '-') ?> · Série: <?= e($os['numero_serie'] ?: '-') ?> · Modelo: <?= e($os['modelo'] ?: '-') ?></div>
                    </div>
                    <div class="col-md-4"><div class="text-muted small text-uppercase fw-bold">Abertura</div><div class="small"><?= format_datetime($os['data_abertura']) ?></div></div>
                    <div class="col-md-4"><div class="text-muted small text-uppercase fw-bold">Técnico</div><div class="small"><?= e($os['tecnico_nome'] ?: 'Não atribuído') ?></div></div>
                    <div class="col-md-4"><div class="text-muted small text-uppercase fw-bold">Prazo estimado</div><div class="small"><?= $os['prazo_estimado'] ? format_date($os['prazo_estimado']) : '-' ?></div></div>
                </div>
                <hr>
                <div class="row g-3">
                    <div class="col-md-6"><div class="text-muted small text-uppercase fw-bold">Defeito informado</div><div class="small"><?= nl2br(e($os['defeito_informado'] ?: '-')) ?></div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase fw-bold">Defeito constatado</div><div class="small"><?= nl2br(e($os['defeito_constatado'] ?: '-')) ?></div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase fw-bold">Diagnóstico</div><div class="small"><?= nl2br(e($os['diagnostico'] ?: '-')) ?></div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase fw-bold">Procedimento de reparo</div><div class="small"><?= nl2br(e($os['procedimento_reparo'] ?: '-')) ?></div></div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-list-check me-2 text-primary"></i>Peças e serviços</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Tipo</th><th>Descrição</th><th class="text-center">Qtd</th><th class="text-end">Unit.</th><th class="text-end">Total</th><th></th></tr></thead>
                        <tbody>
                        <?php if (empty($itens)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">Nenhuma peça ou serviço lançado.</td></tr>
                        <?php else: foreach ($itens as $it): ?>
                            <tr>
                                <td><span class="badge <?= $it['tipo'] === 'peca' ? 'bg-info-subtle text-info-emphasis' : 'bg-success-subtle text-success-emphasis' ?>"><?= $it['tipo'] === 'peca' ? 'Peça' : 'Serviço' ?></span></td>
                                <td><?= e($it['descricao']) ?></td>
                                <td class="text-center"><?= number_br($it['quantidade']) ?></td>
                                <td class="text-end"><?= money($it['valor_unitario']) ?></td>
                                <td class="text-end"><?= money($it['valor_total']) ?></td>
                                <td class="text-end">
                                    <form method="POST" action="<?= url('os/item/remover/' . $it['id']) ?>" data-confirm="Remover este item? Se for peça, o estoque será devolvido.">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <div class="row g-3">
                    <div class="col-md-6">
                        <form method="POST" action="<?= url('os/pecas/' . $os['id']) ?>" class="row g-2 align-items-end">
                            <?= csrf_field() ?>
                            <div class="col-7"><label class="form-label small">Adicionar peça do estoque</label>
                                <select name="peca_id" class="form-select form-select-sm" required>
                                    <option value="">Selecione</option>
                                    <?php foreach ($pecas as $p): ?>
                                        <option value="<?= $p['id'] ?>"><?= e($p['descricao'] . ' (estoque: ' . number_br($p['quantidade']) . ')') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-2"><label class="form-label small">Qtd</label><input type="text" name="quantidade" class="form-control form-control-sm" value="1"></div>
                            <div class="col-3"><button class="btn btn-sm btn-outline-primary w-100"><i class="fas fa-plus"></i></button></div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form method="POST" action="<?= url('os/servicos/' . $os['id']) ?>" class="row g-2 align-items-end">
                            <?= csrf_field() ?>
                            <div class="col-8"><label class="form-label small">Adicionar serviço</label>
                                <select name="servico_id" class="form-select form-select-sm" required>
                                    <option value="">Selecione</option>
                                    <?php foreach ($servicos as $s): ?>
                                        <option value="<?= $s['id'] ?>"><?= e($s['nome'] . ' - ' . money($s['valor_padrao'])) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-2"><label class="form-label small">Qtd</label><input type="text" name="quantidade" class="form-control form-control-sm" value="1"></div>
                            <div class="col-2"><button class="btn btn-sm btn-outline-success w-100"><i class="fas fa-plus"></i></button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fas fa-clock-rotate-left me-2 text-primary"></i>Histórico de status</div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <?php foreach ($historico as $h): $hi = status_os_info($h['status_novo'] ?? ''); ?>
                        <li class="d-flex gap-3 mb-3">
                            <div class="text-muted small text-nowrap" style="width:130px"><?= format_datetime($h['criado_em']) ?></div>
                            <div>
                                <span class="badge bg-<?= $hi['color'] ?> badge-status"><?= e($hi['label']) ?></span>
                                <span class="small text-muted ms-2">por <?= e($h['usuario_nome'] ?: 'sistema') ?></span>
                                <?php if ($h['observacao']): ?><div class="small"><?= e($h['observacao']) ?></div><?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-calculator me-2 text-primary"></i>Resumo financeiro</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Mão de obra</span><span><?= money($os['valor_mao_obra']) ?></span></div>
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Peças</span><span><?= money($os['valor_pecas']) ?></span></div>
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Desconto</span><span class="text-danger">- <?= money($os['desconto']) ?></span></div>
                <hr class="my-2">
                <div class="d-flex justify-content-between fs-5 fw-bold"><span>Total</span><span class="text-primary"><?= money($os['valor_total']) ?></span></div>
                <div class="small text-muted mt-1">Pagamento: <?= e($os['forma_pagamento'] ?: '-') ?> · Garantia: <?= (int) $os['garantia_dias'] ?> dias</div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-arrows-rotate me-2 text-primary"></i>Alterar status</div>
            <div class="card-body">
                <form method="POST" action="<?= url('os/status/' . $os['id']) ?>">
                    <?= csrf_field() ?>
                    <select name="status" class="form-select mb-2">
                        <?php foreach ($statusList as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $os['status'] === $k ? 'selected' : '' ?>><?= e($v[0]) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="observacao" class="form-control mb-2" placeholder="Observação (opcional)">
                    <button class="btn btn-primary w-100"><i class="fas fa-check me-1"></i> Atualizar status</button>
                </form>
            </div>
        </div>

        <?php if ($garantia): ?>
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-shield-halved me-2 text-success"></i>Garantia</div>
            <div class="card-body small">
                <div class="d-flex justify-content-between"><span class="text-muted">Vencimento</span><span><?= format_date($garantia['data_vencimento']) ?></span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Prazo</span><span><?= (int) $garantia['prazo_dias'] ?> dias</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Situação</span><span class="badge bg-<?= $garantia['status'] === 'ativa' ? 'success' : 'secondary' ?>"><?= e(ucfirst($garantia['status'])) ?></span></div>
            </div>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header"><i class="fas fa-circle-info me-2 text-primary"></i>Informações</div>
            <div class="card-body small">
                <div class="mb-2"><span class="text-muted">Acessórios:</span><br><?= e($os['acessorios_recebidos'] ?: 'Não informado') ?></div>
                <div class="mb-2"><span class="text-muted">Condições de entrada:</span><br><?= e($os['condicoes_entrada'] ?: '-') ?></div>
                <?php if ($os['observacoes']): ?><div><span class="text-muted">Observações:</span><br><?= nl2br(e($os['observacoes'])) ?></div><?php endif; ?>
            </div>
        </div>
    </div>
</div>
