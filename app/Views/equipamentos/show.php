<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-tv me-2 text-primary"></i><?= e($equipamento['codigo']) ?></span>
                <a href="<?= url('equipamentos/editar/' . $equipamento['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
            </div>
            <div class="card-body">
                <h5 class="mb-1"><?= e($equipamento['tipo_equipamento']) ?></h5>
                <p class="text-muted small mb-3"><?= e($equipamento['categoria_nome'] ?? '') ?></p>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><i class="fas fa-user me-2 text-muted"></i><a href="<?= url('clientes/ver/' . $equipamento['cliente_id']) ?>"><?= e($equipamento['cliente_nome']) ?></a></li>
                    <li class="mb-2"><i class="fas fa-tag me-2 text-muted"></i><?= e(trim(($equipamento['marca_nome'] ?? '') . ' ' . ($equipamento['modelo'] ?? ''))) ?: '-' ?></li>
                    <li class="mb-2"><i class="fas fa-industry me-2 text-muted"></i><?= e($equipamento['fabricante'] ?: '-') ?></li>
                    <li class="mb-2"><i class="fas fa-barcode me-2 text-muted"></i>Série: <?= e($equipamento['numero_serie'] ?: '-') ?></li>
                    <li class="mb-2"><i class="fas fa-ruler me-2 text-muted"></i><?= $equipamento['polegadas'] ? number_br($equipamento['polegadas'], 0) . ' polegadas' : '-' ?></li>
                    <li class="mb-2"><i class="fas fa-bolt me-2 text-muted"></i><?= e($equipamento['tensao_alimentacao'] ?: '-') ?></li>
                    <li class="mb-2"><i class="fas fa-clipboard-check me-2 text-muted"></i><?= e($equipamento['estado_fisico'] ?: '-') ?></li>
                </ul>
                <hr>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge <?= $equipamento['controle_remoto'] ? 'bg-success' : 'bg-secondary' ?>">Controle remoto</span>
                    <span class="badge <?= $equipamento['cabo_alimentacao'] ? 'bg-success' : 'bg-secondary' ?>">Cabo</span>
                    <span class="badge <?= $equipamento['base_suporte'] ? 'bg-success' : 'bg-secondary' ?>">Base</span>
                    <span class="badge <?= $equipamento['tela_trincada'] ? 'bg-danger' : 'bg-success' ?>"><?= $equipamento['tela_trincada'] ? 'Tela danificada' : 'Tela OK' ?></span>
                </div>
                <?php if ($equipamento['acessorios_recebidos']): ?><hr><p class="small mb-0"><strong>Acessórios:</strong> <?= nl2br(e($equipamento['acessorios_recebidos'])) ?></p><?php endif; ?>
                <?php if ($equipamento['observacoes_tecnicas']): ?><p class="small mb-0 mt-2"><strong>Obs. técnicas:</strong> <?= nl2br(e($equipamento['observacoes_tecnicas'])) ?></p><?php endif; ?>
            </div>
            <div class="card-footer">
                <a href="<?= url('os/cadastro?cliente_id=' . $equipamento['cliente_id'] . '&equipamento_id=' . $equipamento['id']) ?>" class="btn btn-sm btn-primary w-100"><i class="fas fa-plus me-1"></i> Abrir OS deste equipamento</a>
            </div>
        </div>

        <?php if (!empty($fotos)): ?>
        <div class="card mt-3">
            <div class="card-header"><i class="fas fa-images me-2 text-primary"></i>Fotos</div>
            <div class="card-body d-flex flex-wrap gap-2">
                <?php foreach ($fotos as $f): ?>
                    <div class="position-relative">
                        <a href="<?= url('public/' . $f['caminho']) ?>" target="_blank"><img src="<?= url('public/' . $f['caminho']) ?>" style="height:100px;width:150px;border-radius:8px;object-fit:cover"></a>
                        <form method="POST" action="<?= url('equipamentos/foto/excluir/' . $f['id']) ?>" class="position-absolute top-0 end-0" data-confirm="Remover esta foto?">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-danger py-0 px-1" title="Remover"><i class="fas fa-times"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="fas fa-file-lines me-2 text-primary"></i>Ordens de Serviço</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Nº</th><th>Abertura</th><th>Defeito</th><th>Status</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        <?php if (empty($ordens)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Nenhuma OS.</td></tr>
                        <?php else: foreach ($ordens as $o): $info = status_os_info($o['status']); ?>
                            <tr>
                                <td><a href="<?= url('os/ver/' . $o['id']) ?>"><?= e($o['numero']) ?></a></td>
                                <td><?= format_date($o['data_abertura']) ?></td>
                                <td class="small"><?= e(mb_strimwidth($o['defeito_informado'] ?? '-', 0, 45, '...')) ?></td>
                                <td><span class="badge bg-<?= $info['color'] ?> badge-status"><?= e($info['label']) ?></span></td>
                                <td class="text-end"><?= money($o['valor_total']) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
