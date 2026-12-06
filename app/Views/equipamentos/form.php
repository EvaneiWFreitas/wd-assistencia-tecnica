<?php
$val = fn($k, $d = '') => old($k, $equipamento[$k] ?? $d);
$checked = fn($k) => (int) old($k, $equipamento[$k] ?? 0) === 1;
$selectedCliente = (int) old('cliente_id', $equipamento['cliente_id'] ?? $clienteSelecionado);
?>
<div class="card">
    <div class="card-header"><i class="fas fa-tv me-2 text-primary"></i><?= $equipamento ? 'Editar equipamento' : 'Novo equipamento' ?></div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('equipamentos/salvar') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($equipamento['id'] ?? 0) ?>">

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" class="form-control" value="<?= e($val('codigo', $nextCodigo)) ?>" readonly>
                </div>
                <div class="col-md-9">
                    <label class="form-label required">Cliente proprietário</label>
                    <select name="cliente_id" class="form-select" required>
                        <option value="">Selecione o cliente</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $selectedCliente === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['codigo'] . ' - ' . $c['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Categoria</label>
                    <select name="categoria_id" class="form-select">
                        <option value="">Selecione</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (int) $val('categoria_id') === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Tipo de equipamento</label>
                    <input type="text" name="tipo_equipamento" class="form-control" value="<?= e($val('tipo_equipamento')) ?>" placeholder="Ex.: Smart TV 43 polegadas" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fabricante</label>
                    <input type="text" name="fabricante" class="form-control" value="<?= e($val('fabricante')) ?>" placeholder="Ex.: Samsung">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Marca</label>
                    <select name="marca_id" class="form-select">
                        <option value="">Selecione</option>
                        <?php foreach ($marcas as $m): ?>
                            <option value="<?= $m['id'] ?>" <?= (int) $val('marca_id') === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nova marca (opcional)</label>
                    <input type="text" name="marca" class="form-control" placeholder="Cadastrar marca">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Modelo</label>
                    <input type="text" name="modelo" class="form-control" value="<?= e($val('modelo')) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Número de série</label>
                    <input type="text" name="numero_serie" class="form-control" value="<?= e($val('numero_serie')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Polegadas</label>
                    <input type="text" name="polegadas" class="form-control" value="<?= e($val('polegadas')) ?>" placeholder="Ex.: 43">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tensão de alimentação</label>
                    <input type="text" name="tensao_alimentacao" class="form-control" value="<?= e($val('tensao_alimentacao')) ?>" placeholder="Ex.: 127V/220V">
                </div>

                <div class="col-12">
                    <label class="form-label">Estado físico</label>
                    <input type="text" name="estado_fisico" class="form-control" value="<?= e($val('estado_fisico')) ?>" placeholder="Ex.: Bom estado, com riscos na carcaça">
                </div>

                <div class="col-12">
                    <label class="form-label d-block">Acessórios recebidos</label>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="controle_remoto" id="cr" <?= $checked('controle_remoto') ? 'checked' : '' ?>><label class="form-check-label" for="cr">Controle remoto</label></div>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="cabo_alimentacao" id="ca" <?= $checked('cabo_alimentacao') ? 'checked' : '' ?>><label class="form-check-label" for="ca">Cabo de alimentação</label></div>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="base_suporte" id="bs" <?= $checked('base_suporte') ? 'checked' : '' ?>><label class="form-check-label" for="bs">Base / suporte</label></div>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="tela_trincada" id="tt" <?= $checked('tela_trincada') ? 'checked' : '' ?>><label class="form-check-label text-danger" for="tt">Tela trincada/danificada</label></div>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Outros acessórios / observações de entrada</label>
                    <textarea name="acessorios_recebidos" class="form-control" rows="2"><?= e($val('acessorios_recebidos')) ?></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Observações técnicas</label>
                    <textarea name="observacoes_tecnicas" class="form-control" rows="3"><?= e($val('observacoes_tecnicas')) ?></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Fotografias do equipamento</label>
                    <input type="file" name="fotos[]" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                    <div class="form-text">JPG, PNG, WEBP ou GIF · até 5 MB por arquivo.</div>
                    <?php if (!empty($fotos)): ?>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <?php foreach ($fotos as $f): ?>
                                <div class="position-relative">
                                    <a href="<?= url('public/' . $f['caminho']) ?>" target="_blank"><img src="<?= url('public/' . $f['caminho']) ?>" style="height:80px;border-radius:8px;object-fit:cover"></a>
                                    <button type="submit" form="foto-del-<?= (int) $f['id'] ?>" class="btn btn-sm btn-danger py-0 px-1 position-absolute top-0 end-0" title="Remover"><i class="fas fa-times"></i></button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Salvar</button>
                <a href="<?= url('equipamentos') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($fotos)): ?>
    <?php foreach ($fotos as $f): ?>
        <form id="foto-del-<?= (int) $f['id'] ?>" method="POST" action="<?= url('equipamentos/foto/excluir/' . $f['id']) ?>" class="d-none" data-confirm="Remover esta foto?">
            <?= csrf_field() ?>
        </form>
    <?php endforeach; ?>
<?php endif; ?>
