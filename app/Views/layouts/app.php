<?php
use App\Core\Flash;

$user = $auth ?? null;
$pageTitle = $pageTitle ?? 'Painel';
$temaPadrao = (string) setting('tema_padrao', 'light');
$theme = str_starts_with($temaPadrao, 'dark') ? 'dark' : 'light';
$flash = Flash::all();
$currentPath = \App\Core\Router::currentPath();
$logo = setting('empresa_logo', '');
$empresa = setting('empresa_nome', 'W&D Assistência Técnica');
$isActive = function ($prefix) use ($currentPath) {
    if ($prefix === 'dashboard' || $prefix === '/') {
        return $currentPath === '/' || $currentPath === 'dashboard';
    }
    return $currentPath === $prefix || str_starts_with($currentPath, $prefix . '/');
};
$menu = [
    'Principal' => [
        ['dashboard', 'fa-gauge-high', 'Dashboard', 'dashboard.acessar'],
    ],
    'Atendimento' => [
        ['clientes', 'fa-users', 'Clientes', 'clientes.acessar'],
        ['equipamentos', 'fa-tv', 'Equipamentos', 'equipamentos.acessar'],
        ['defeitos', 'fa-bug', 'Defeitos', 'defeitos.acessar'],
        ['os', 'fa-file-circle-check', 'Ordens de Serviço', 'os.acessar'],
        ['solicitacoes', 'fa-globe', 'Solicitações do Site', 'os.acessar'],
        ['orcamentos', 'fa-file-invoice-dollar', 'Orçamentos', 'orcamentos.acessar'],
        ['garantias', 'fa-shield-halved', 'Garantias', 'garantias.acessar'],
    ],
    'Estoque' => [
        ['pecas', 'fa-boxes-stacked', 'Peças & Estoque', 'estoque.acessar'],
        ['fornecedores', 'fa-truck-field', 'Fornecedores', 'fornecedores.acessar'],
    ],
    'Gestão' => [
        ['tecnicos', 'fa-user-gear', 'Técnicos', 'tecnicos.acessar'],
        ['financeiro', 'fa-sack-dollar', 'Financeiro', 'financeiro.acessar'],
        ['relatorios', 'fa-chart-column', 'Relatórios', 'relatorios.acessar'],
    ],
    'Sistema' => [
        ['usuarios', 'fa-user-shield', 'Usuários', 'usuarios.acessar'],
        ['site-conteudo', 'fa-globe', 'Conteúdo do Site', 'configuracoes.acessar'],
        ['configuracoes', 'fa-gear', 'Configurações', 'configuracoes.acessar'],
        ['licenca', 'fa-key', 'Licença', 'licenca.acessar'],
        ['backup', 'fa-database', 'Backup', 'backup.acessar'],
        ['auditoria', 'fa-clipboard-list', 'Auditoria', 'auditoria.acessar'],
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="<?= e($theme) ?>" data-wd-theme="<?= e($temaPadrao) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle) ?> · <?= e($empresa) ?></title>
    <?php $favicon = setting('site_favicon', '') ?: $logo; ?>
    <link rel="icon" href="<?= $favicon ? url('public/' . $favicon) : '' ?>" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body data-base="<?= e(base_path()) ?>">
<div class="app-wrapper">
    <aside class="sidebar">
<a class="sidebar-brand" href="<?= url('dashboard') ?>">
    <?php if ($logo): ?>
        <img src="<?= url('public/' . $logo) ?>" alt="Logo" style="height:32px; margin-right:8px;">
        <span class="brand-text"><?= e($empresa) ?></span>
    <?php else: ?>
        <i class="fas fa-building"></i>
        <span class="brand-text">W&D ERP</span>
    <?php endif; ?>
</a>
        <nav class="sidebar-nav">
            <?php foreach ($menu as $group => $items): ?>
                <?php
                $visible = array_filter($items, fn($i) => $can($i[3]));
                if (empty($visible)) continue;
                ?>
                <div class="nav-label"><?= e($group) ?></div>
                <?php foreach ($visible as $item): ?>
                    <a class="nav-link <?= $isActive($item[0]) ? 'active' : '' ?>" href="<?= url($item[0]) ?>">
                        <i class="fas <?= $item[1] ?>"></i><span><?= e($item[2]) ?></span>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="<?= url('site') ?>" target="_blank" class="nav-link"><i class="fas fa-globe"></i><span>Ver site</span></a>
            <a href="<?= url('logout') ?>" class="nav-link text-danger"><i class="fas fa-right-from-bracket"></i><span>Sair</span></a>
        </div>
    </aside>
    <div class="sidebar-backdrop"></div>

    <div class="main-content">
        <header class="topbar">
            <button class="btn btn-light mobile-toggle" id="mobileSidebarToggle"><i class="fas fa-bars"></i></button>
            <button class="btn btn-light d-none d-lg-inline-flex" id="sidebarCollapseToggle"><i class="fas fa-bars"></i></button>
            <h1 class="page-heading"><?= e($pageTitle) ?></h1>
            <div class="ms-auto d-flex align-items-center gap-2">
                <button class="btn btn-light" id="themeToggle" title="Alternar tema"><i class="fas fa-moon"></i></button>
                <a class="btn btn-light" href="<?= url('site') ?>" target="_blank" title="Ver site público"><i class="fas fa-globe"></i></a>
                <a class="btn btn-light" href="<?= url('consulta') ?>" target="_blank" title="Consulta pública de OS"><i class="fas fa-magnifying-glass"></i></a>
                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <span class="avatar-circle"><?php if (!empty($user['foto'])): ?><img src="<?= url('public/' . $user['foto']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%"><?php else: ?><?= e(mb_strtoupper(mb_substr($user['nome'] ?? 'U', 0, 1))) ?><?php endif; ?></span>
                        <span class="d-none d-md-inline text-start" style="line-height:1.1">
                            <small class="d-block fw-semibold"><?= e($user['nome'] ?? 'Usuário') ?></small>
                            <small class="text-muted"><?= e($user['perfil_nome'] ?? '') ?></small>
                        </span>
                        <i class="fas fa-chevron-down small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted"><?= e($user['email'] ?? '') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= url('logout') ?>"><i class="fas fa-right-from-bracket me-2"></i>Sair</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content-area">
            <?php if (($license['expiring'] ?? false) && ($license['active'] ?? false)): ?>
                <div class="alert alert-warning d-flex align-items-center">
                    <i class="fas fa-triangle-exclamation me-2"></i>
                    <div>Sua licença expira em <strong><?= (int) $license['days'] ?> dia(s)</strong>. <a href="<?= url('licenca') ?>">Renove agora</a>.</div>
                </div>
            <?php endif; ?>

            <?php foreach ($flash as $type => $messages): ?>
                <?php $cls = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'][$type] ?? 'secondary'; ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="alert alert-<?= $cls ?> alert-dismissible fade show" data-autodismiss>
                        <?= e($msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>

            <?= $content ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<script>
    if (window.jQuery && jQuery.fn.DataTable) {
        jQuery('.datatable').DataTable({
            language: {
                search: 'Pesquisar:',
                lengthMenu: 'Mostrar _MENU_ registros',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                infoEmpty: 'Nenhum registro',
                infoFiltered: '(filtrado de _MAX_ registros)',
                zeroRecords: 'Nenhum registro encontrado',
                paginate: { first: 'Primeiro', last: 'Último', next: 'Próximo', previous: 'Anterior' }
            },
            pageLength: 25,
            order: []
        });
    }
</script>
<?= $scripts ?? '' ?>
</body>
</html>
