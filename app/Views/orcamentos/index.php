<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-file-invoice-dollar me-2 text-primary"></i>Orçamentos</span>
        <a href="<?= url('orcamentos/cadastro') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Novo orçamento</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead><tr><th>Nº</th><th>Cliente</th><th>OS vinculada</th><th>Validade</th><th>Status</th><th class="text-end">Total</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                <?php if (empty($orcamentos)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">Nenhum orçamento.</td></tr>
                <?php else: foreach ($orcamentos as $o):
                    $colors = ['pendente' => 'warning', 'aprovado' => 'success', 'recusado' => 'danger', 'cancelado' => 'secondary']; ?>
                    <tr>
                        <td><a href="<?= url('orcamentos/ver/' . $o['id']) ?>" class="fw-semibold"><?= e($o['numero']) ?></a></td>
                        <td><?= e($o['cliente_nome']) ?></td>
                        <td><?= $o['os_numero'] ? '<a href="' . url('os/ver/' . $o['os_id']) . '">' . e($o['os_numero']) . '</a>' : '-' ?></td>
                        <td><?= format_date($o['validade']) ?></td>
                        <td><span class="badge bg-<?= $colors[$o['status']] ?? 'secondary' ?>"><?= e(ucfirst($o['status'])) ?></span></td>
                        <td class="text-end"><?= money($o['valor_total']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('orcamentos/ver/' . $o['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                            <a href="<?= url('orcamentos/imprimir/' . $o['id']) ?>" target="_blank" class="btn btn-sm btn-outline-dark"><i class="fas fa-print"></i></a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
