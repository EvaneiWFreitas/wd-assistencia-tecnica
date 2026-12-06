<div class="card mb-3">
    <div class="card-header"><i class="fas fa-database me-2 text-primary"></i>Backup do banco de dados</div>
    <div class="card-body">
        <div class="alert alert-warning small"><i class="fas fa-triangle-exclamation me-1"></i> Os backups são salvos em <code>storage/backups</code>. Recomenda-se baixar e guardar uma cópia em local seguro.</div>
        <form method="POST" action="<?= url('backup/criar') ?>">
            <?= csrf_field() ?>
            <button class="btn btn-primary"><i class="fas fa-plus me-1"></i> Gerar novo backup agora</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-box-archive me-2 text-primary"></i>Backups disponíveis</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Arquivo</th><th>Tamanho</th><th>Gerado em</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                <?php if (empty($arquivos)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Nenhum backup encontrado.</td></tr>
                <?php else: foreach ($arquivos as $a): ?>
                    <tr>
                        <td class="fw-semibold"><i class="fas fa-file-code text-secondary me-1"></i><?= e($a['nome']) ?></td>
                        <td><?= number_format($a['tamanho'] / 1024, 1, ',', '.') ?> KB</td>
                        <td class="small"><?= format_datetime($a['data']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url('backup/download/' . $a['nome']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> Baixar</a>
                            <form method="POST" action="<?= url('backup/restaurar') ?>" class="d-inline" data-confirm="Restaurar este backup? Os dados atuais serão sobrescritos!">
                                <?= csrf_field() ?><input type="hidden" name="arquivo" value="<?= e($a['nome']) ?>">
                                <button class="btn btn-sm btn-outline-warning"><i class="fas fa-rotate-left"></i> Restaurar</button>
                            </form>
                            <form method="POST" action="<?= url('backup/excluir/' . $a['nome']) ?>" class="d-inline" data-confirm="Excluir este arquivo de backup?">
                                <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
