<div class="card mb-3">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="fas fa-chart-simple me-2 text-primary"></i><?= e($titulo) ?></span>
        <div class="d-flex gap-1 no-print">
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="window.print()"><i class="fas fa-print me-1"></i> Imprimir</button>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="window.print()" title="Na janela de impressão, escolha 'Salvar como PDF'."><i class="fas fa-file-pdf me-1"></i> Salvar em PDF</button>
            <a href="<?= url('relatorios/' . $tipo . '/exportar?de=' . e($de) . '&ate=' . e($ate)) ?>" class="btn btn-sm btn-success"><i class="fas fa-file-csv me-1"></i> Exportar CSV</a>
        </div>
    </div>
    <div class="card-body">
        <form class="row g-2 no-print" method="GET" action="<?= url('relatorios/' . $tipo) ?>">
            <div class="col-md-3"><label class="form-label small">De</label><input type="date" name="de" class="form-control" value="<?= e($de) ?>"></div>
            <div class="col-md-3"><label class="form-label small">Até</label><input type="date" name="ate" class="form-control" value="<?= e($ate) ?>"></div>
            <div class="col-md-3 d-flex align-items-end"><button class="btn btn-outline-primary"><i class="fas fa-filter me-1"></i> Atualizar</button></div>
            <div class="col-md-3 d-flex align-items-end justify-content-end"><a href="<?= url('relatorios') ?>" class="btn btn-light">Voltar</a></div>
        </form>
    </div>
</div>

<?php if (!empty($resumo)): ?>
<div class="row g-2 mb-3">
    <?php foreach ($resumo as $k => $v): ?>
        <div class="col-6 col-md-3"><div class="card stat-card"><div class="card-body py-2"><div class="text-muted small"><?= e($k) ?></div><div class="fs-5 fw-bold"><?= e($v) ?></div></div></div></div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover datatable mb-0">
                <thead><tr><?php foreach ($colunas as $label): ?><th><?= e($label) ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                <?php if (empty($linhas)): ?>
                    <tr><td colspan="<?= count($colunas) ?>" class="text-center text-muted py-4">Nenhum registro encontrado.</td></tr>
                <?php else: foreach ($linhas as $linha): ?>
                    <tr><?php foreach (array_keys($colunas) as $key): ?><td><?= e($linha[$key] ?? '') ?></td><?php endforeach; ?></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
