<?php include __DIR__ . '/home_styles.php'; ?>

<div class="topbar">
  <div class="container">
    <div class="row">
      <div class="items">
        <?php if ($tel): ?><span><i class="fa-solid fa-phone"></i><a href="tel:<?= e(preg_replace('/\D+/', '', $tel)) ?>"><?= e($tel) ?></a></span><?php endif; ?>
        <?php if (!empty($empresa['email'])): ?><span class="hide-m"><i class="fa-solid fa-envelope"></i><a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a></span><?php endif; ?>
        <span class="hide-m"><i class="fa-regular fa-clock"></i><?= e($empresa['horario'] ?? 'Seg a Sex: 08h Ã s 18h') ?></span>
      </div>
      <div class="items">
        <span><i class="fa-solid fa-location-dot"></i><?= e($enderecoCompleto ?: ($empresa['cidade'] ?? 'Atendimento especializado')) ?></span>
      </div>
    </div>
  </div>
</div>

<header class="header">
  <div class="container">
    <div class="nav" id="mainNav">
      <a class="brand" href="<?= url('') ?>">
        <?php
          $logoMenu = !empty($empresa['logo_menu']) ? $empresa['logo_menu'] : (!empty($empresa['logo']) ? $empresa['logo'] : '');
        ?>
        <?php if (!empty($logoMenu)): ?>
          <img src="<?= url('public/' . e($logoMenu)) ?>" alt="<?= e($nomeEmpresa) ?>" class="brand-logo">
        <?php else: ?>
          <span class="brand-mark"><i class="fa-solid fa-screwdriver-wrench"></i></span>
        <?php endif; ?>
        <span><?= e($nomeEmpresa) ?><small><?= e($empresa['brand_subtitulo'] ?? 'Assistência Técnica Especializada') ?></small></span>
      </a>
      <button class="mobile-toggle" id="mobileToggle" aria-label="Abrir menu"><i class="fa-solid fa-bars"></i></button>
      <nav class="nav-links">
        <?php for($i=1;$i<=4;$i++): $lbl=$empresa['menu_'.$i.'_label']??''; $href=$empresa['menu_'.$i.'_href']??''; if(trim((string)$lbl)==='') continue; $isAnchor = str_starts_with((string)$href,'#'); ?>
          <a href="<?= $isAnchor ? e(url('site') . $href) : e(url(ltrim((string)$href,'/'))) ?>"><?= e($lbl) ?></a>
        <?php endfor; ?>
      </nav>
      <div class="nav-cta">
        <?php $cta1Href = (string)($empresa['menu_cta1_href'] ?? 'login'); $cta1Anchor = str_starts_with($cta1Href,'#'); ?>
        <a class="btn btn-outline btn-icon" href="<?= $cta1Anchor ? e(url('site') . $cta1Href) : e(url(ltrim($cta1Href,'/'))) ?>" aria-label="<?= e($empresa['menu_cta1_label'] ?? 'Área do cliente') ?>" title="<?= e($empresa['menu_cta1_label'] ?? 'Área do cliente') ?>"><i class="fa-regular fa-user"></i></a>
        <?php $cta2Href = (string)($empresa['menu_cta2_href'] ?? '#solicitar'); $cta2Anchor = str_starts_with($cta2Href,'#'); ?>
        <a class="btn btn-primary" href="<?= $cta2Anchor ? e(url('site') . $cta2Href) : e(url(ltrim($cta2Href,'/'))) ?>"><?= e($empresa['menu_cta2_label'] ?? 'Solicitar Orçamento') ?></a>
      </div>
    </div>
  </div>
</header>



