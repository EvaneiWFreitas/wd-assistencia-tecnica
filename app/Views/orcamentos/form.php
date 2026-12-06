<div class="card">
    <div class="card-header"><i class="fas fa-file-invoice-dollar me-2 text-primary"></i>Gerar orçamento</div>
    <div class="card-body">
        <?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

        <form method="POST" action="<?= url('orcamentos/salvar') ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">Ordem de serviço</label>
                    <select name="os_id" class="form-select" required>
                        <option value="">Selecione a OS</option>
                        <?php foreach ($ordens as $o): ?>
                            <option value="<?= $o['id'] ?>" <?= $os && $os['id'] == $o['id'] ? 'selected' : '' ?>><?= e($o['numero'] . ' - ' . $o['cliente_nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Validade</label>
                    <input type="date" name="validade" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Mão de obra (R$)</label>
                    <input type="text" name="valor_mao_obra" class="form-control" data-mask="money" value="<?= $os ? e($os['valor_mao_obra']) : '0,00' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Desconto (R$)</label>
                    <input type="text" name="desconto" class="form-control" data-mask="money" value="0,00">
                </div>
                <div class="col-md-9">
                    <label class="form-label">Observações</label>
                    <input type="text" name="observacoes" class="form-control">
                </div>
            </div>
            <div class="alert alert-info small mt-3">
                <i class="fas fa-circle-info me-1"></i> O orçamento copiará automaticamente as peças e serviços já lançados na OS selecionada.
            </div>
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Gerar orçamento</button>
                <a href="<?= url('orcamentos') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
