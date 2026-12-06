<?php
$val = fn($k, $d = '') => old($k, $fornecedor[$k] ?? $d);
$estados = ['AC'=>'Acre','AL'=>'Alagoas','AP'=>'Amapá','AM'=>'Amazonas','BA'=>'Bahia','CE'=>'Ceará','DF'=>'Distrito Federal','ES'=>'Espírito Santo','GO'=>'Goiás','MA'=>'Maranhão','MT'=>'Mato Grosso','MS'=>'Mato Grosso do Sul','MG'=>'Minas Gerais','PA'=>'Pará','PB'=>'Paraíba','PR'=>'Paraná','PE'=>'Pernambuco','PI'=>'Piauí','RJ'=>'Rio de Janeiro','RN'=>'Rio Grande do Norte','RS'=>'Rio Grande do Sul','RO'=>'Rondônia','RR'=>'Roraima','SC'=>'Santa Catarina','SP'=>'São Paulo','SE'=>'Sergipe','TO'=>'Tocantins'];
$isPJ = $val('tipo', 'PJ') === 'PJ';
?>
<div class="card">
    <div class="card-header"><i class="fas fa-truck-field me-2 text-primary"></i><?= $fornecedor ? 'Editar fornecedor' : 'Novo fornecedor' ?></div>
    <div class="card-body">
        <?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="POST" action="<?= url('fornecedores/salvar') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($fornecedor['id'] ?? 0) ?>">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label d-block">Tipo</label>
                    <div class="btn-group w-100">
                        <input type="radio" class="btn-check" name="tipo" id="fPJ" value="PJ" <?= $isPJ ? 'checked' : '' ?>>
                        <label class="btn btn-outline-primary" for="fPJ">PJ</label>
                        <input type="radio" class="btn-check" name="tipo" id="fPF" value="PF" <?= $isPJ ? '' : 'checked' ?>>
                        <label class="btn btn-outline-primary" for="fPF">PF</label>
                    </div>
                </div>
                <div class="col-md-9"><label class="form-label required">Nome / Razão Social</label><input type="text" name="nome" class="form-control" value="<?= e($val('nome')) ?>" required></div>
                <div class="col-md-4"><label class="form-label">CPF / CNPJ</label><input type="text" name="cpf_cnpj" class="form-control" value="<?= e($val('cpf_cnpj')) ?>" data-mask="cpf"></div>
                <div class="col-md-4"><label class="form-label">Telefone</label><input type="text" name="telefone" class="form-control" value="<?= e($val('telefone')) ?>" data-mask="phone"></div>
                <div class="col-md-4"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" value="<?= e($val('email')) ?>"></div>
                <div class="col-md-3"><label class="form-label">CEP</label><input type="text" name="cep" class="form-control" value="<?= e($val('cep')) ?>" data-mask="cep" data-cep></div>
                <div class="col-md-6"><label class="form-label">Endereço</label><input type="text" name="endereco" class="form-control" value="<?= e($val('endereco')) ?>"></div>
                <div class="col-md-3"><label class="form-label">Número</label><input type="text" name="numero" class="form-control" value="<?= e($val('numero')) ?>"></div>
                <div class="col-md-4"><label class="form-label">Complemento</label><input type="text" name="complemento" class="form-control" value="<?= e($val('complemento')) ?>"></div>
                <div class="col-md-4"><label class="form-label">Bairro</label><input type="text" name="bairro" class="form-control" value="<?= e($val('bairro')) ?>"></div>
                <div class="col-md-3"><label class="form-label">Cidade</label><input type="text" name="cidade" class="form-control" value="<?= e($val('cidade')) ?>"></div>
                <div class="col-md-1">
                    <label class="form-label">UF</label>
                    <select name="estado" class="form-select"><option value="">--</option><?php foreach ($estados as $uf => $n): ?><option value="<?= $uf ?>" <?= $val('estado') === $uf ? 'selected' : '' ?>><?= $uf ?></option><?php endforeach; ?></select>
                </div>
                <div class="col-md-4"><label class="form-label">Pessoa de contato</label><input type="text" name="contato" class="form-control" value="<?= e($val('contato')) ?>"></div>
                <div class="col-12"><label class="form-label">Produtos fornecidos</label><input type="text" name="produtos_fornecidos" class="form-control" value="<?= e($val('produtos_fornecidos')) ?>"></div>
                <div class="col-12"><label class="form-label">Observações</label><textarea name="observacoes" class="form-control" rows="2"><?= e($val('observacoes')) ?></textarea></div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Salvar</button>
                <a href="<?= url('fornecedores') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
