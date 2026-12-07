<?php
$nomeEmpresa = $nomeEmpresa ?? setting('empresa_nome', 'W&D Assistência Técnica');
$favicon = '';
if (isset($empresa) && is_array($empresa) && !empty($empresa['favicon'])) {
    $favicon = $empresa['favicon'];
} else {
    $favicon = (string) setting('site_favicon', '');
}
$faviconUrl = $favicon ? url('public/' . $favicon) : url('public/uploads/logo/' . '');
if (!$favicon) {
    // fallback to company logo if any
    $logoFallback = (string) setting('empresa_logo', '');
    $faviconUrl = $logoFallback ? url('public/' . $logoFallback) : '';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($nomeEmpresa) ?> - Assistência técnica especializada em eletrônicos. Solicite orçamento online e acompanhe sua ordem de serviço.">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle ?? $nomeEmpresa) ?></title>
    <?php if (!empty($faviconUrl)): ?>
    <link rel="icon" href="<?= e($faviconUrl) ?>">
    <link rel="shortcut icon" href="<?= e($faviconUrl) ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>body{font-family:'Inter','Segoe UI',system-ui,-apple-system,Arial,sans-serif}</style>
</head>
<body>
<?= $content ?>
</body>
</html>
