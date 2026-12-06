<?php
use App\Core\Flash;
$flash = Flash::all();
$empresa = setting('empresa_nome', 'W&D Assistência Técnica');
$logo = setting('empresa_logo', '');
?>
<div class="min-vh-100 d-flex flex-column" style="background:linear-gradient(135deg,#0f172a,#1e3a8a);">
    <div class="container py-5">
        <div class="text-center text-white mb-4">
            <?php if ($logo): ?><img src="<?= url('public/' . e($logo)) ?>" alt="logo" style="max-height:70px" class="mb-2"><?php endif; ?>
            <h1 class="h3 fw-bold"><?= e($empresa) ?></h1>
            <p class="opacity-75 mb-0">Acompanhe o andamento do seu equipamento</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <?php foreach ($flash as $type => $message): ?>
                    <div class="alert alert-<?= $type === 'error' ? 'danger' : e($type) ?>"><?= e($message) ?></div>
                <?php endforeach; ?>

                <div class="card shadow-lg mb-4">
                    <div class="card-body p-4">
                        <form method="POST" action="<?= url('consulta') ?>" class="row g-3">
                            <?= csrf_field() ?>
                            <div class="col-md-5"><label class="form-label">Número da OS</label><input type="text" name="codigo" class="form-control" placeholder="Ex.: OS00001" value="<?= e($codigo) ?>" required></div>
                            <div class="col-md-5"><label class="form-label">CPF/CNPJ (opcional)</label><input type="text" name="documento" class="form-control" data-mask="cpf" placeholder="Para mais segurança"></div>
                            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100"><i class="fas fa-magnifying-glass"></i></button></div>
                        </form>
                    </div>
                </div>

                <?php if (!empty($erro)): ?>
                    <div class="alert alert-danger"><i class="fas fa-circle-exclamation me-1"></i> <?= e($erro) ?></div>
                <?php endif; ?>

                <?php if ($os): $info = status_os_info($os['status']); ?>
                    <div class="card shadow-lg">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fw-bold">OS <?= e($os['numero']) ?></span>
                            <span class="badge bg-<?= $info['color'] ?>"><?= e($info['label']) ?></span>
                        </div>
                        <div class="card-body">
                            <div class="row g-3 small">
                                <div class="col-sm-6"><div class="text-muted text-uppercase fw-bold">Cliente</div><?= e($os['cliente_nome']) ?></div>
                                <div class="col-sm-6"><div class="text-muted text-uppercase fw-bold">Equipamento</div><?= e(trim(($os['tipo_equipamento'] ?? '') . ' ' . ($os['modelo'] ?? ''))) ?: '-' ?></div>
                                <div class="col-sm-6"><div class="text-muted text-uppercase fw-bold">Abertura</div><?= format_datetime($os['data_abertura']) ?></div>
                                <div class="col-sm-6"><div class="text-muted text-uppercase fw-bold">Prazo estimado</div><?= $os['prazo_estimado'] ? format_date($os['prazo_estimado']) : '-' ?></div>
                                <div class="col-sm-6"><div class="text-muted text-uppercase fw-bold">Técnico</div><?= e($os['tecnico_nome'] ?: 'A definir') ?></div>
                                <div class="col-sm-6"><div class="text-muted text-uppercase fw-bold">Valor total</div><?= money($os['valor_total']) ?></div>
                                <div class="col-12"><div class="text-muted text-uppercase fw-bold">Defeito relatado</div><?= nl2br(e($os['defeito_informado'] ?: '-')) ?></div>
                            </div>

                            <hr>
                            <h6 class="text-uppercase text-muted small fw-bold mb-3">Andamento</h6>
                            <ul class="list-unstyled mb-0">
                                <?php foreach ($historico as $h): $hi = status_os_info($h['status_novo'] ?? ''); ?>
                                    <li class="d-flex gap-2 mb-2">
                                        <div class="text-muted small text-nowrap" style="width:120px"><?= format_datetime($h['criado_em']) ?></div>
                                        <div><span class="badge bg-<?= $hi['color'] ?>"><?= e($hi['label']) ?></span>
                                        <?php if ($h['observacao']): ?><span class="small text-muted ms-1"><?= e($h['observacao']) ?></span><?php endif; ?></div>
                                    </li>
                                <?php endforeach; ?>
                                <?php if (empty($historico)): ?><li class="text-muted small">Sem atualizações.</li><?php endif; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <a href="<?= url('login') ?>" class="text-white-50 small text-decoration-none"><i class="fas fa-lock me-1"></i> Área restrita</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
