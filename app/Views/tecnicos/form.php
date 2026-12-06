<?php $val = fn($k, $d = '') => old($k, $tecnico[$k] ?? $d); ?>
<div class="card">
    <div class="card-header"><i class="fas fa-screwdriver-wrench me-2 text-primary"></i><?= $tecnico ? 'Editar técnico' : 'Novo técnico' ?></div>
    <div class="card-body">
        <?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="POST" action="<?= url('tecnicos/salvar') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($tecnico['id'] ?? 0) ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label required">Nome</label><input type="text" name="nome" class="form-control" value="<?= e($val('nome')) ?>" required></div>
                <div class="col-md-3"><label class="form-label">CPF</label><input type="text" name="cpf" class="form-control" value="<?= e($val('cpf')) ?>" data-mask="cpf"></div>
                <div class="col-md-3"><label class="form-label">Telefone</label><input type="text" name="telefone" class="form-control" value="<?= e($val('telefone')) ?>" data-mask="phone"></div>
                <div class="col-md-6"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" value="<?= e($val('email')) ?>"></div>
                <div class="col-md-6"><label class="form-label">Endereço</label><input type="text" name="endereco" class="form-control" value="<?= e($val('endereco')) ?>"></div>
                <div class="col-md-6"><label class="form-label">Especialidade</label><input type="text" name="especialidade" class="form-control" value="<?= e($val('especialidade')) ?>" placeholder="TV, placas, fontes..."></div>
                <div class="col-md-3"><label class="form-label">Data de contratação</label><input type="date" name="data_contratacao" class="form-control" value="<?= e($val('data_contratacao')) ?>"></div>
                <div class="col-md-3">
                    <label class="form-label">Situação</label>
                    <select name="situacao" class="form-select">
                        <option value="ativo" <?= $val('situacao', 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                        <option value="inativo" <?= $val('situacao') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Comissão (%)</label><input type="number" step="0.01" min="0" max="100" name="comissao_percentual" class="form-control" value="<?= e($val('comissao_percentual', '0')) ?>"></div>
                <div class="col-md-6">
                    <label class="form-label">Foto do técnico</label>
                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                    <div class="form-text">JPG, PNG, WEBP ou GIF · até 5 MB.</div>
                    <?php if (!empty($tecnico['foto'])): ?>
                        <div class="mt-2">
                            <a href="<?= url('public/' . $tecnico['foto']) ?>" target="_blank"><img src="<?= url('public/' . $tecnico['foto']) ?>" style="height:80px;border-radius:8px;object-fit:cover"></a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-12"><label class="form-label">Observações</label><textarea name="observacoes" class="form-control" rows="2"><?= e($val('observacoes')) ?></textarea></div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Salvar</button>
                <a href="<?= url('tecnicos') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
