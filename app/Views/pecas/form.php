<?php $val = fn($k, $d = '') => old($k, $peca[$k] ?? $d); ?>
<div class="card">
    <div class="card-header"><i class="fas fa-box me-2 text-primary"></i><?= $peca ? 'Editar peça' : 'Nova peça' ?></div>
    <div class="card-body">
        <?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="POST" action="<?= url('pecas/salvar') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($peca['id'] ?? 0) ?>">
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Código</label><input type="text" name="codigo" class="form-control" value="<?= e($nextCodigo) ?>" <?= $peca ? 'readonly' : '' ?>></div>
                <div class="col-md-9"><label class="form-label required">Descrição</label><input type="text" name="descricao" class="form-control" value="<?= e($val('descricao')) ?>" required></div>
                <div class="col-md-4">
                    <label class="form-label">Marca</label>
                    <select name="marca_id" class="form-select">
                        <option value="">Selecione</option>
                        <?php foreach ($marcas as $m): ?><option value="<?= $m['id'] ?>" <?= (int) $val('marca_id') === (int) $m['id'] ? 'selected' : '' ?>><?= e($m['nome']) ?></option><?php endforeach; ?>
                    </select>
                    <input type="text" name="marca_nome" class="form-control mt-1" placeholder="Ou digite nova marca">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Categoria</label>
                    <select name="categoria_id" class="form-select">
                        <option value="">Selecione</option>
                        <?php foreach ($categorias as $c): ?><option value="<?= $c['id'] ?>" <?= (int) $val('categoria_id') === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fornecedor</label>
                    <select name="fornecedor_id" class="form-select">
                        <option value="">Selecione</option>
                        <?php foreach ($fornecedores as $f): ?><option value="<?= $f['id'] ?>" <?= (int) $val('fornecedor_id') === (int) $f['id'] ? 'selected' : '' ?>><?= e($f['nome']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Quantidade em estoque</label><input type="text" name="quantidade" class="form-control" value="<?= e($val('quantidade', '0')) ?>" data-mask="money" <?= $peca ? 'readonly' : '' ?>></div>
                <div class="col-md-3"><label class="form-label">Estoque mínimo</label><input type="text" name="estoque_minimo" class="form-control" value="<?= e($val('estoque_minimo', '0')) ?>" data-mask="money"></div>
                <div class="col-md-3"><label class="form-label">Custo de aquisição</label><input type="text" name="custo_aquisicao" class="form-control" value="<?= e($val('custo_aquisicao', '0,00')) ?>" data-mask="money"></div>
                <div class="col-md-3"><label class="form-label">Preço de venda</label><input type="text" name="preco_venda" class="form-control" value="<?= e($val('preco_venda', '0,00')) ?>" data-mask="money"></div>
                <div class="col-md-6"><label class="form-label">Localização</label><input type="text" name="localizacao" class="form-control" value="<?= e($val('localizacao')) ?>" placeholder="Prateleira, caixa..."></div>
            </div>
            <?php if ($peca): ?><div class="form-text mt-2">A quantidade só pode ser alterada via movimentação de estoque.</div><?php endif; ?>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Salvar</button>
                <a href="<?= url('pecas') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
