<?php
$estados = ['AC'=>'Acre','AL'=>'Alagoas','AP'=>'Amapá','AM'=>'Amazonas','BA'=>'Bahia','CE'=>'Ceará','DF'=>'Distrito Federal','ES'=>'Espírito Santo','GO'=>'Goiás','MA'=>'Maranhão','MT'=>'Mato Grosso','MS'=>'Mato Grosso do Sul','MG'=>'Minas Gerais','PA'=>'Pará','PB'=>'Paraíba','PR'=>'Paraná','PE'=>'Pernambuco','PI'=>'Piauí','RJ'=>'Rio de Janeiro','RN'=>'Rio Grande do Norte','RS'=>'Rio Grande do Sul','RO'=>'Rondônia','RR'=>'Roraima','SC'=>'Santa Catarina','SP'=>'São Paulo','SE'=>'Sergipe','TO'=>'Tocantins'];
$val = fn($k, $d = '') => old($k, $cliente[$k] ?? $d);
$tipoAtual = old('tipo', $cliente['tipo'] ?? 'PF');
?>
<div class="card">
    <div class="card-header"><i class="fas fa-user me-2 text-primary"></i><?= $cliente ? 'Editar cliente' : 'Novo cliente' ?></div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('clientes/salvar') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($cliente['id'] ?? 0) ?>">

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" class="form-control" value="<?= e($val('codigo', $nextCodigo)) ?>" readonly>
                </div>
                <div class="col-md-5">
                    <label class="form-label d-block">Tipo</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipo" id="tipoPF" value="PF" <?= $tipoAtual === 'PJ' ? '' : 'checked' ?>>
                        <label class="form-check-label" for="tipoPF">Pessoa Física</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipo" id="tipoPJ" value="PJ" <?= $tipoAtual === 'PJ' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="tipoPJ">Pessoa Jurídica</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Nome / Razão social</label>
                    <input type="text" name="nome" class="form-control" value="<?= e($val('nome')) ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label required">CPF/CNPJ</label>
                    <input type="text" name="cpf_cnpj" class="form-control" value="<?= e($val('cpf_cnpj')) ?>" data-mask="cpf" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">RG / Inscrição estadual</label>
                    <input type="text" name="rg_ie" class="form-control" value="<?= e($val('rg_ie')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Data de nascimento</label>
                    <input type="date" name="data_nascimento" class="form-control" value="<?= e($val('data_nascimento')) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="telefone" class="form-control" value="<?= e($val('telefone')) ?>" data-mask="phone">
                </div>
                <div class="col-md-4">
                    <label class="form-label">WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control" value="<?= e($val('whatsapp')) ?>" data-mask="phone">
                </div>
                <div class="col-md-4">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?= e($val('email')) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">CEP</label>
                    <input type="text" name="cep" class="form-control" value="<?= e($val('cep')) ?>" data-mask="cep" data-cep>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Endereço</label>
                    <input type="text" name="endereco" class="form-control" value="<?= e($val('endereco')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Número</label>
                    <input type="text" name="numero" class="form-control" value="<?= e($val('numero')) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Complemento</label>
                    <input type="text" name="complemento" class="form-control" value="<?= e($val('complemento')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bairro</label>
                    <input type="text" name="bairro" class="form-control" value="<?= e($val('bairro')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cidade</label>
                    <input type="text" name="cidade" class="form-control" value="<?= e($val('cidade')) ?>">
                </div>
                <div class="col-md-1">
                    <label class="form-label">UF</label>
                    <select name="estado" class="form-select">
                        <option value="">--</option>
                        <?php foreach ($estados as $uf => $nomeUf): ?>
                            <option value="<?= $uf ?>" <?= $val('estado') === $uf ? 'selected' : '' ?>><?= $uf ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Foto do cliente</label>
                    <input type="file" name="foto[]" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                    <div class="form-text">JPG, PNG, WEBP ou GIF · até 5 MB por arquivo.</div>
                    <?php if (!empty($cliente['foto'])): ?>
                        <div class="mt-2">
                            <a href="<?= url('public/' . $cliente['foto']) ?>" target="_blank"><img src="<?= url('public/' . $cliente['foto']) ?>" style="height:80px;border-radius:8px;object-fit:cover"></a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label class="form-label">Observações</label>
                    <textarea name="observacoes" class="form-control" rows="3"><?= e($val('observacoes')) ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Salvar</button>
                <a href="<?= url('clientes') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
