<?php
/*
 * W&D - ERP Assistência Técnica
 * Instalador (wizard). Acesse /install/ pelo navegador.
 */

require dirname(__DIR__) . '/bootstrap.php';

$lockFile = STORAGE_PATH . '/installed.lock';
$installed = is_file($lockFile);

if ($installed) {
    header('Location: ' . url('login'));
    exit;
}

$erros = [];
$sucesso = false;

$defaults = [
    'db_host' => config('database.host'),
    'db_port' => config('database.port'),
    'db_name' => config('database.database'),
    'db_user' => config('database.username'),
    'db_pass' => config('database.password'),
    'empresa' => 'W&D Assistência Técnica',
    'admin_nome' => '',
    'admin_email' => '',
];

$post = array_merge($defaults, array_map(fn($v) => is_string($v) ? trim($v) : $v, $_POST));

$checks = [
    'PHP >= 8.2' => version_compare(PHP_VERSION, '8.2.0', '>='),
    'Extensão PDO MySQL' => extension_loaded('pdo_mysql'),
    'Extensão mbstring' => extension_loaded('mbstring'),
    'Extensão fileinfo' => extension_loaded('fileinfo'),
    'Diretório storage gravável' => is_writable(STORAGE_PATH),
    'Diretório public/uploads gravável' => is_dir(PUBLIC_PATH . '/uploads') || is_writable(PUBLIC_PATH),
    'Arquivo database/install.sql' => is_file(BASEPATH . '/database/install.sql'),
];

function split_sql(string $sql): array
{
    // Remove comentários de linha inteira (-- ...), que não devem grudar na instrução seguinte.
    $sql = preg_replace('/^[ \t]*--.*$/m', '', $sql);
    $statements = [];
    $buffer = '';
    $len = strlen($sql);
    $quote = null;
    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        if ($quote !== null) {
            $buffer .= $ch;
            if ($ch === '\\' && $i + 1 < $len) {
                $buffer .= $sql[++$i];
                continue;
            }
            if ($ch === $quote) {
                $quote = null;
            }
            continue;
        }
        if ($ch === "'" || $ch === '"') {
            $quote = $ch;
            $buffer .= $ch;
            continue;
        }
        if ($ch === ';') {
            $stmt = trim($buffer);
            if ($stmt !== '') $statements[] = $stmt;
            $buffer = '';
            continue;
        }
        $buffer .= $ch;
    }
    $stmt = trim($buffer);
    if ($stmt !== '') $statements[] = $stmt;
    return $statements;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['instalar'])) {
    $adminSenha = $_POST['admin_senha'] ?? '';
    $adminSenha2 = $_POST['admin_senha2'] ?? '';

    if ($post['db_name'] === '') $erros[] = 'Informe o nome do banco de dados.';
    if ($post['db_user'] === '') $erros[] = 'Informe o usuário do banco.';
    if ($post['empresa'] === '') $erros[] = 'Informe o nome da empresa.';
    if ($post['admin_nome'] === '') $erros[] = 'Informe o nome do administrador.';
    if (!filter_var($post['admin_email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail do administrador inválido.';
    if (strlen($adminSenha) < 6) $erros[] = 'A senha do administrador deve ter ao menos 6 caracteres.';
    if ($adminSenha !== $adminSenha2) $erros[] = 'As senhas não conferem.';
    if (!in_array(false, $checks, true)) {
        // ok
    } else {
        $erros[] = 'Requisitos do servidor não atendidos.';
    }

    if (!$erros) {
        try {
            $host = $post['db_host'];
            $port = (int) $post['db_port'];
            $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $post['db_user'], $post['db_pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', $post['db_name']) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo->exec('USE `' . str_replace('`', '', $post['db_name']) . '`');

            $sql = file_get_contents(BASEPATH . '/database/install.sql');
            foreach (split_sql($sql) as $stmt) {
                if (trim($stmt) === '' || str_starts_with(ltrim($stmt), '--')) {
                    continue;
                }
                $pdo->exec($stmt);
            }

            $perfilId = (int) $pdo->query("SELECT id FROM perfis WHERE slug = 'super_admin' LIMIT 1")->fetchColumn();
            if (!$perfilId) $perfilId = 1;

            $hash = password_hash($adminSenha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha, perfil_id, status) VALUES (?,?,?,?,1)');
            $stmt->execute([$post['admin_nome'], $post['admin_email'], $hash, $perfilId]);

            $upd = $pdo->prepare("UPDATE configuracoes SET valor = ? WHERE chave = 'empresa_nome'");
            $upd->execute([$post['empresa']]);

            $venc = date('Y-m-d', strtotime('+30 days'));
            $pdo->prepare("INSERT INTO licencas (tipo, data_inicio, data_vencimento, status, bloqueado) VALUES ('demo', CURDATE(), ?, 'ativa', 0)")->execute([$venc]);

            $envLines = [
                'APP_NAME="W&D ERP Assistência Técnica"',
                'APP_ENV=production',
                'APP_DEBUG=false',
                'APP_URL=',
                'APP_TIMEZONE=America/Sao_Paulo',
                'APP_KEY=' . bin2hex(random_bytes(24)),
                '',
                'DB_HOST=' . $post['db_host'],
                'DB_PORT=' . $port,
                'DB_DATABASE=' . $post['db_name'],
                'DB_USERNAME=' . $post['db_user'],
                'DB_PASSWORD=' . $post['db_pass'],
                '',
                'SESSION_LIFETIME=7200',
                'LOGIN_MAX_ATTEMPTS=5',
                'LOGIN_LOCK_MINUTES=15',
            ];
            file_put_contents(BASEPATH . '/.env', implode(PHP_EOL, $envLines) . PHP_EOL);

            foreach ([STORAGE_PATH . '/logs', STORAGE_PATH . '/backups', PUBLIC_PATH . '/uploads/logo'] as $dir) {
                if (!is_dir($dir)) @mkdir($dir, 0775, true);
            }

            file_put_contents($lockFile, date('Y-m-d H:i:s') . PHP_EOL);
            $sucesso = true;
        } catch (\Throwable $e) {
            $erros[] = 'Erro na instalação: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalação · W&D ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>body{background:linear-gradient(135deg,#0f172a,#1e3a8a);min-height:100vh}</style>
</head>
<body class="py-4">
<div class="container" style="max-width:860px">
    <div class="text-center text-white mb-4">
        <h1 class="h3 fw-bold mb-1"><i class="fas fa-screwdriver-wrench me-2"></i>W&D ERP Assistência Técnica</h1>
        <p class="opacity-75 mb-0">Assistente de instalação</p>
    </div>

    <?php if ($sucesso): ?>
        <div class="card shadow-lg">
            <div class="card-body text-center p-5">
                <i class="fas fa-circle-check fa-3x text-success mb-3"></i>
                <h2 class="h4">Instalação concluída!</h2>
                <p class="text-muted">O sistema está pronto para uso. Por segurança, exclua ou renomeie a pasta <code>install/</code>.</p>
                <a href="<?= url('login') ?>" class="btn btn-primary btn-lg mt-2"><i class="fas fa-right-to-bracket me-1"></i> Ir para o login</a>
            </div>
        </div>
    <?php else: ?>
        <?php if ($erros): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($erros as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>

        <div class="card shadow-lg mb-3">
            <div class="card-header"><i class="fas fa-list-check me-2"></i>Verificação do servidor</div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($checks as $label => $ok): ?>
                        <div class="col-md-6 mb-1">
                            <i class="fas <?= $ok ? 'fa-circle-check text-success' : 'fa-circle-xmark text-danger' ?> me-1"></i>
                            <?= htmlspecialchars($label) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <form method="POST" class="card shadow-lg">
            <div class="card-header"><i class="fas fa-database me-2"></i>Banco de dados</div>
            <div class="card-body row g-3">
                <div class="col-md-8"><label class="form-label">Host</label><input type="text" name="db_host" class="form-control" value="<?= htmlspecialchars($post['db_host']) ?>" required></div>
                <div class="col-md-4"><label class="form-label">Porta</label><input type="number" name="db_port" class="form-control" value="<?= htmlspecialchars((string) $post['db_port']) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Banco de dados</label><input type="text" name="db_name" class="form-control" value="<?= htmlspecialchars($post['db_name']) ?>" required></div>
                <div class="col-md-3"><label class="form-label">Usuário</label><input type="text" name="db_user" class="form-control" value="<?= htmlspecialchars($post['db_user']) ?>" required></div>
                <div class="col-md-3"><label class="form-label">Senha</label><input type="password" name="db_pass" class="form-control" value="<?= htmlspecialchars($post['db_pass']) ?>"></div>
            </div>
            <div class="card-header border-top"><i class="fas fa-user-shield me-2"></i>Administrador e empresa</div>
            <div class="card-body row g-3">
                <div class="col-12"><label class="form-label">Nome da empresa</label><input type="text" name="empresa" class="form-control" value="<?= htmlspecialchars($post['empresa']) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Nome do administrador</label><input type="text" name="admin_nome" class="form-control" value="<?= htmlspecialchars($post['admin_nome']) ?>" required></div>
                <div class="col-md-6"><label class="form-label">E-mail (login)</label><input type="email" name="admin_email" class="form-control" value="<?= htmlspecialchars($post['admin_email']) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Senha</label><input type="password" name="admin_senha" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Confirmar senha</label><input type="password" name="admin_senha2" class="form-control" required></div>
            </div>
            <div class="card-body border-top text-end">
                <button type="submit" name="instalar" value="1" class="btn btn-primary btn-lg" <?= in_array(false, $checks, true) ? 'disabled' : '' ?>>
                    <i class="fas fa-rocket me-1"></i> Instalar
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
