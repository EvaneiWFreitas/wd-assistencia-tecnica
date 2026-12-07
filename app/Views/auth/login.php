<?php
use App\Core\Flash;
$flash = Flash::all();
$empresa = setting('empresa_nome', 'W&D Assistência Técnica');
$logo = setting('empresa_logo', '');
?>
<div class="auth-page">
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="d-inline-grid mb-2" style="width:64px;height:64px;border-radius:16px;background:linear-gradient(135deg,#1466d8,#22c1a5);place-items:center;color:#fff;font-size:1.6rem;">
                <i class="fas fa-screwdriver-wrench"></i>
            </div>
            <?php if ($logo): ?>
                <img src="<?= url('public/' . e($logo)) ?>" alt="logo" style="max-height:56px" class="d-block mx-auto mb-2">
            <?php endif; ?>
            <h4 class="mb-1 fw-bold"><?= e($empresa) ?></h4>
            <p class="text-muted small mb-0">Painel administrativo · ERP</p>
        </div>

        <?php foreach ($flash as $type => $messages): ?>
            <?php $cls = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'][$type] ?? 'secondary'; ?>
            <?php foreach ($messages as $msg): ?>
                <div class="alert alert-<?= $cls ?> py-2 small"><?= e($msg) ?></div>
            <?php endforeach; ?>
        <?php endforeach; ?>

        <form method="POST" action="<?= url('login') ?>" autocomplete="off">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" required autofocus placeholder="seu@email.com">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Senha</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="senha" class="form-control" required placeholder="••••••••">
                </div>
            </div>
            <button class="btn btn-primary w-100 py-2">
                <i class="fas fa-right-to-bracket me-2"></i> Entrar
            </button>
        </form>

        <div class="text-center mt-3 d-flex flex-column gap-2">
            <a href="<?= url('consulta') ?>" class="small text-decoration-none">
                <i class="fas fa-magnifying-glass me-1"></i> Consultar ordem de serviço
            </a>
            <a href="<?= url('site') ?>" class="small text-decoration-none">
                <i class="fas fa-globe me-1"></i> Ir para o site
            </a>
        </div>
    </div>
</div>
