<?php
$grupoLabels = ['empresa' => 'Empresa', 'numeracao' => 'Numeração', 'termos' => 'Termos', 'aparencia' => 'Aparência', 'email' => 'E-mail', 'geral' => 'Geral'];
$longos = ['termos_garantia', 'termos_recebimento'];
$logo = setting('empresa_logo', '');
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-gear me-2 text-primary"></i>Configurações do sistema</span>
        <a href="<?= url('backup') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-database me-1"></i> Backup</a>
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs mb-3" role="tablist">
            <?php $i = 0; foreach ($grupos as $grupo => $itens): $i++; ?>
                <li class="nav-item"><button class="nav-link <?= $i === 1 ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#tab-<?= e($grupo) ?>"><?= e($grupoLabels[$grupo] ?? ucfirst($grupo)) ?></button></li>
            <?php endforeach; ?>
        </ul>

        <form method="POST" action="<?= url('configuracoes/salvar') ?>">
            <?= csrf_field() ?>
            <div class="tab-content">
                <?php $i = 0; foreach ($grupos as $grupo => $itens): $i++; ?>
                    <div class="tab-pane fade <?= $i === 1 ? 'show active' : '' ?>" id="tab-<?= e($grupo) ?>">
                        <div class="row g-3">
                            <?php foreach ($itens as $cfg):
                                if ($cfg['chave'] === 'empresa_logo') continue;
                                $isLong = in_array($cfg['chave'], $longos, true);
                                $isTema = $cfg['chave'] === 'tema_padrao';
                                $label = ucwords(str_replace(['empresa_', '_'], ['', ' '], $cfg['chave']));
                            ?>
                                <div class="col-md-<?= $isLong ? '12' : '6' ?>">
                                    <label class="form-label small text-muted"><?= e($label) ?></label>
                                    <?php if ($isTema): ?>
                                        <select name="config[<?= e($cfg['chave']) ?>]" class="form-select">
                                            <?php foreach (tema_padrao_opcoes() as $temaKey => $temaLabel): ?>
                                                <option value="<?= e($temaKey) ?>" <?= $cfg['valor'] === $temaKey ? 'selected' : '' ?>><?= e($temaLabel) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php elseif ($isLong): ?>
                                        <textarea name="config[<?= e($cfg['chave']) ?>]" class="form-control" rows="3"><?= e($cfg['valor']) ?></textarea>
                                    <?php else: ?>
                                        <input type="<?= str_contains($cfg['chave'], 'senha') || str_contains($cfg['chave'], 'pass') ? 'password' : 'text' ?>" name="config[<?= e($cfg['chave']) ?>]" class="form-control" value="<?= e($cfg['valor']) ?>">
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Salvar configurações</button>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header"><i class="fas fa-image me-2 text-primary"></i>Logo da empresa</div>
    <div class="card-body d-flex flex-wrap align-items-center gap-4">
        <div>
            <?php if ($logo): ?>
                <img src="<?= url('public/' . e($logo)) ?>" alt="Logo" style="max-height:90px;max-width:240px" class="border rounded p-1 bg-white">
            <?php else: ?>
                <div class="text-muted small border rounded p-3">Nenhuma logo enviada</div>
            <?php endif; ?>
        </div>
        <form method="POST" action="<?= url('configuracoes/logo') ?>" enctype="multipart/form-data" class="d-flex gap-2 align-items-end">
            <?= csrf_field() ?>
            <div><label class="form-label small">Enviar nova logo (JPG, PNG, WEBP — máx. 2MB)</label><input type="file" name="logo" class="form-control" accept="image/*" required></div>
            <button class="btn btn-outline-primary"><i class="fas fa-upload me-1"></i> Enviar</button>
        </form>
    </div>
</div>
