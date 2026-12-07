<?php $empresa = setting('empresa_nome', 'W&D Assistência Técnica'); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Impressão') ?> · <?= e($empresa) ?></title>
    <?= favicon_tags() ?>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #111; margin: 0; background: #f3f4f6; }
        .toolbar { position: sticky; top: 0; background: #1f2937; padding: 10px 16px; display: flex; gap: 8px; justify-content: flex-end; }
        .toolbar a, .toolbar button { background: #2563eb; color: #fff; border: 0; border-radius: 6px; padding: 8px 14px; text-decoration: none; font-size: 14px; cursor: pointer; }
        .toolbar .secondary { background: #4b5563; }
        .sheet { background: #fff; width: 210mm; min-height: 297mm; margin: 16px auto; padding: 14mm; box-shadow: 0 2px 12px rgba(0,0,0,.15); }
        .sheet.compact { width: 80mm; min-height: auto; padding: 6mm; }
        h1, h2, h3, h4 { margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        .muted { color: #666; }
        .small { font-size: 12px; }
        .tiny { font-size: 10px; }
        .b { font-weight: bold; }
        .row { display: flex; gap: 12px; }
        .col { flex: 1; }
        .line { border-top: 1px solid #999; margin: 6px 0; }
        .box { border: 1px solid #999; padding: 8px; border-radius: 4px; }
        .sign { margin-top: 40px; display: flex; gap: 40px; }
        .sign div { flex: 1; border-top: 1px solid #333; padding-top: 4px; text-align: center; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet { box-shadow: none; margin: 0; width: auto; min-height: auto; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="#" onclick="window.print(); return false;">Imprimir / Salvar PDF</a>
        <a href="<?= url('os') ?>" class="secondary">Voltar</a>
    </div>
    <?= $content ?>
</body>
</html>
