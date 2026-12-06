<?php $statusList = status_os_list(); ?>
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="<?= url('os') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Pesquisar</label>
                <input type="text" name="q" class="form-control" placeholder="Nº OS, cliente, equipamento, série" value="<?= e($q) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Todos os status</option>
                    <?php foreach ($statusList as $k => $v): ?>
                        <option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($v[0]) ?> (<?= (int) ($totais[$k] ?? 0) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><label class="form-label">De</label><input type="date" name="de" class="form-control" value="<?= e($de) ?>"></div>
            <div class="col-md-2"><label class="form-label">Até</label><input type="date" name="ate" class="form-control" value="<?= e($ate) ?>"></div>
            <div class="col-md-1 d-grid"><button class="btn btn-primary"><i class="fas fa-filter"></i></button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-file-circle-check me-2 text-primary"></i>Ordens de Serviço (<?= count($ordens) ?>)</span>
        <a href="<?= url('os/cadastro') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Nova OS</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead><tr>
                    <th>Nº</th><th>Cliente</th><th>Equipamento</th><th>Abertura</th><th>Técnico</th>
                    <th>Status</th><th class="text-end">Total</th><th class="text-end">Ações</th>
                </tr></thead>
                <tbody>
                <?php if (empty($ordens)): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">Nenhuma ordem de serviço.</td></tr>
                <?php else: foreach ($ordens as $o): $info = status_os_info($o['status']); ?>
                    <tr>
                        <td><a href="<?= url('os/ver/' . $o['id']) ?>" class="fw-semibold"><?= e($o['numero']) ?></a></td>
                        <td><?= e($o['cliente_nome']) ?></td>
                        <td class="small"><?= e($o['equip_codigo'] ?? '-') ?><br><span class="text-muted"><?= e(mb_strimwidth($o['tipo_equipamento'] ?? '', 0, 30, '...')) ?></span></td>
                        <td class="small"><?= format_date($o['data_abertura']) ?></td>
                        <td class="small"><?= e($o['tecnico_nome'] ?: '-') ?></td>
                        <td><span class="badge bg-<?= $info['color'] ?> badge-status"><?= e($info['label']) ?></span></td>
                        <td class="text-end"><?= money($o['valor_total']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('os/ver/' . $o['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Ver"><i class="fas fa-eye"></i></a>
                            <a href="<?= url('os/editar/' . $o['id']) ?>" class="btn btn-sm btn-outline-primary" title="Editar"><i class="fas fa-pen"></i></a>
                            <a href="<?= url('os/imprimir/' . $o['id']) ?>" target="_blank" class="btn btn-sm btn-outline-dark" title="Imprimir"><i class="fas fa-print"></i></a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
