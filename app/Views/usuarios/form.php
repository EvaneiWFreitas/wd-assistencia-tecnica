<?php $val = fn($k, $d = '') => old($k, $usuario[$k] ?? $d); ?>
<div class="card">
    <div class="card-header"><i class="fas fa-user-gear me-2 text-primary"></i><?= $usuario ? 'Editar usuário' : 'Novo usuário' ?></div>
    <div class="card-body">
        <?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="POST" action="<?= url('usuarios/salvar') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($usuario['id'] ?? 0) ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label required">Nome</label><input type="text" name="nome" class="form-control" value="<?= e($val('nome')) ?>" required></div>
                <div class="col-md-6"><label class="form-label required">E-mail</label><input type="email" name="email" class="form-control" value="<?= e($val('email')) ?>" required></div>
                <div class="col-md-4"><label class="form-label <?= $usuario ? '' : 'required' ?>">Senha</label><input type="password" name="senha" class="form-control" autocomplete="new-password" placeholder="<?= $usuario ? 'Deixe em branco para manter' : '' ?>" <?= $usuario ? '' : 'required' ?>></div>
                <div class="col-md-4">
                    <label class="form-label required">Perfil</label>
                    <select name="perfil_id" class="form-select" required>
                        <option value="">Selecione</option>
                        <?php foreach ($perfis as $p): ?><option value="<?= $p['id'] ?>" <?= (int) $val('perfil_id') === (int) $p['id'] ? 'selected' : '' ?>><?= e($p['nome']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Técnico vinculado</label>
                    <select name="tecnico_id" class="form-select">
                        <option value="">-</option>
                        <?php foreach ($tecnicos as $t): ?><option value="<?= $t['id'] ?>" <?= (int) $val('tecnico_id') === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label">Telefone</label><input type="text" name="telefone" class="form-control" value="<?= e($val('telefone')) ?>" data-mask="phone"></div>
                <div class="col-md-6">
                    <label class="form-label">Foto do usuário</label>
                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                    <div class="form-text">JPG, PNG, WEBP ou GIF · até 5 MB.</div>
                    <?php if (!empty($usuario['foto'])): ?>
                        <div class="mt-2">
                            <a href="<?= url('public/' . $usuario['foto']) ?>" target="_blank"><img src="<?= url('public/' . $usuario['foto']) ?>" style="height:80px;border-radius:8px;object-fit:cover"></a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" <?= (int) $val('status', 1) === 1 ? 'selected' : '' ?>>Ativo</option>
                        <option value="0" <?= (int) $val('status', 1) === 0 ? 'selected' : '' ?>>Inativo</option>
                    </select>
                </div>
            </div>

            <h6 class="text-uppercase text-muted small fw-bold mt-4 mb-2">Permissões adicionais</h6>
            <p class="small text-muted">As permissões do perfil já são aplicadas automaticamente. Marque aqui para conceder permissões extras a este usuário.</p>
            <div class="row g-2">
                <?php foreach ($permissoes as $grupo => $lista): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="border rounded p-2 h-100">
                            <div class="fw-semibold small mb-1"><?= e($grupo) ?></div>
                            <?php foreach ($lista as $perm): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissoes[]" value="<?= $perm['id'] ?>" id="perm<?= $perm['id'] ?>" <?= in_array((int) $perm['id'], $selecionadas, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="perm<?= $perm['id'] ?>"><?= e($perm['descricao'] ?: $perm['chave']) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Salvar</button>
                <a href="<?= url('usuarios') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
