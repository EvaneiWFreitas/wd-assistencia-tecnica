<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-screwdriver-wrench me-2 text-primary"></i>Dados do técnico</span>
                <a href="<?= url('tecnicos/editar/' . $tecnico['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <?php if (!empty($tecnico['foto'])): ?>
                        <a href="<?= url('public/' . $tecnico['foto']) ?>" target="_blank"><img src="<?= url('public/' . $tecnico['foto']) ?>" alt="Foto do técnico" class="rounded-circle" style="height:72px;width:72px;object-fit:cover"></a>
                    <?php else: ?>
                        <span class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle" style="height:72px;width:72px"><i class="fas fa-user-gear fa-2x"></i></span>
                    <?php endif; ?>
                    <div>
                        <h5 class="mb-1"><?= e($tecnico['nome']) ?></h5>
                        <span class="badge bg-<?= $tecnico['situacao'] === 'ativo' ? 'success' : 'secondary' ?>"><?= e(ucfirst($tecnico['situacao'])) ?></span>
                    </div>
                </div>
                <ul class="list-unstyled small mb-0">
                    <?php if ($tecnico['especialidade']): ?><li class="mb-2"><i class="fas fa-star me-2 text-muted"></i><?= e($tecnico['especialidade']) ?></li><?php endif; ?>
                    <?php if ($tecnico['cpf']): ?><li class="mb-2"><i class="fas fa-id-badge me-2 text-muted"></i><?= e(format_document($tecnico['cpf'])) ?></li><?php endif; ?>
                    <?php if ($tecnico['telefone']): ?><li class="mb-2"><i class="fas fa-phone me-2 text-muted"></i><?= e(format_phone($tecnico['telefone'])) ?></li><?php endif; ?>
                    <?php if ($tecnico['email']): ?><li class="mb-2"><i class="fas fa-envelope me-2 text-muted"></i><?= e($tecnico['email']) ?></li><?php endif; ?>
                    <?php if ($tecnico['endereco']): ?><li class="mb-2"><i class="fas fa-location-dot me-2 text-muted"></i><?= e($tecnico['endereco']) ?></li><?php endif; ?>
                    <?php if ($tecnico['data_contratacao']): ?><li class="mb-2"><i class="fas fa-calendar-check me-2 text-muted"></i>Contratado em <?= format_date($tecnico['data_contratacao']) ?></li><?php endif; ?>
                    <li class="mb-2"><i class="fas fa-percent me-2 text-muted"></i>Comissão: <?= number_br($tecnico['comissao_percentual'], 2) ?>%</li>
                    <li class="mb-2"><i class="fas fa-calendar-plus me-2 text-muted"></i>Cadastrado em <?= format_date($tecnico['criado_em']) ?></li>
                </ul>
                <?php if ($tecnico['observacoes']): ?>
                    <hr><p class="small mb-0 text-muted"><?= nl2br(e($tecnico['observacoes'])) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4"><div class="text-muted small">OS</div><div class="fs-5 fw-bold"><?= (int) $totais['total_os'] ?></div></div>
                    <div class="col-4"><div class="text-muted small">Entregues</div><div class="fs-5 fw-bold text-success"><?= (int) $totais['total_entregues'] ?></div></div>
                    <div class="col-4"><div class="text-muted small">Faturado</div><div class="fs-5 fw-bold"><?= money($totais['total_valor']) ?></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-file-lines me-2 text-primary"></i>Ordens de Serviço (<?= count($ordens) ?>)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Nº</th><th>Cliente</th><th>Abertura</th><th>Status</th><th class="text-end">Total</th><th></th></tr></thead>
                        <tbody>
                        <?php if (empty($ordens)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">Nenhuma OS atribuída.</td></tr>
                        <?php else: foreach ($ordens as $o): $info = status_os_info($o['status']); ?>
                            <tr>
                                <td><a href="<?= url('os/ver/' . $o['id']) ?>"><?= e($o['numero']) ?></a></td>
                                <td><?= e($o['cliente_nome']) ?></td>
                                <td><?= format_date($o['data_abertura']) ?></td>
                                <td><span class="badge bg-<?= $info['color'] ?> badge-status"><?= e($info['label']) ?></span></td>
                                <td class="text-end"><?= money($o['valor_total']) ?></td>
                                <td class="text-end"><a href="<?= url('os/ver/' . $o['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
