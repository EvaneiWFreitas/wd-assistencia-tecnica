<?php
use App\Core\Flash;
$flash = Flash::all();
$empresa = setting('empresa_nome', 'W&D Assistência Técnica');
$temaPadrao = (string) setting('tema_padrao', 'light');
$theme = str_starts_with($temaPadrao, 'dark') ? 'dark' : 'light';
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="<?= e($theme) ?>" data-wd-theme="<?= e($temaPadrao) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle ?? 'Acesso') ?> · <?= e($empresa) ?></title>
    <?= favicon_tags() ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body data-base="<?= e(base_path()) ?>">
<?= $content ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<?= $scripts ?? '' ?>
</body>
</html>
