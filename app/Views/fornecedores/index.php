<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-truck-field me-2 text-primary"></i>Fornecedores</span>
        <a href="<?= url('fornecedores/cadastro') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Novo fornecedor</a>
    </div>
    <div class="card-body">
        <form class="row g-2 mb-3" method="GET" action="<?= url('fornecedores') ?>">
            <div class="col-md-6"><input type="text" name="q" class="form-control" placeholder="Buscar por nome, documento ou telefone" value="<?= e($q) ?>"></div>
            <div class="col-md-2"><button class="btn btn-outline-primary"><i class="fas fa-search me-1"></i> Buscar</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead><tr><th>Nome</th><th>Documento</th><th>Contato</th><th>Cidade</th><th class="text-center">Peças</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                <?php foreach ($fornecedores as $f): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($f['nome']) ?></td>
                        <td><?= e(format_document($f['cpf_cnpj'])) ?></td>
                        <td class="small"><?= e($f['telefone'] ? format_phone($f['telefone']) : '-') ?><br><?= e($f['contato'] ?: '') ?></td>
                        <td class="small"><?= e($f['cidade'] ?: '-') ?><?= $f['estado'] ? '/' . e($f['estado']) : '' ?></td>
                        <td class="text-center"><?= (int) $f['total_pecas'] ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('fornecedores/editar/' . $f['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
                            <form method="POST" action="<?= url('fornecedores/excluir/' . $f['id']) ?>" class="d-inline" data-confirm="Excluir este fornecedor?">
                                <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
