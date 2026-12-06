<div class="card">
    <div class="card-body text-center py-5">
        <div class="display-1 fw-bold text-primary"><?= (int) ($code ?? 404) ?></div>
        <h2 class="h4 mb-2"><?= ($code ?? 404) === 403 ? 'Acesso negado' : (($code ?? 404) === 404 ? 'Página não encontrada' : 'Ocorreu um erro') ?></h2>
        <p class="text-muted"><?= e($message ?? 'Não foi possível processar a solicitação.') ?></p>
        <a href="<?= url('dashboard') ?>" class="btn btn-primary"><i class="fas fa-house me-1"></i> Voltar ao dashboard</a>
    </div>
</div>
