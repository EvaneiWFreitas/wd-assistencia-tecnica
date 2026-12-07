<?php
$config = $config ?? [];
$heroImages = $heroImages ?? [];
$val = fn($k, $d='') => e($config[$k] ?? $d);
$logoMenu = $config['site_logo_menu'] ?? '';
$favicon = $config['site_favicon'] ?? '';
$logoEmpresa = $config['empresa_logo'] ?? '';
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <h5 class="mb-0">Conteúdo do Site</h5>
    <div class="text-muted small">Gerencie as informações, imagens de fundo e ícones da página pública.</div>
  </div>
  <a href="<?= url('site') ?>" target="_blank" class="btn btn-outline-primary btn-sm"><i class="fas fa-globe me-1"></i> Ver site</a>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card mb-3">
      <div class="card-header"><i class="fas fa-pen-to-square me-2 text-primary"></i>Informações do site / empresa</div>
      <div class="card-body">
        <form method="POST" action="<?= url('site-conteudo/salvar') ?>">
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Nome da empresa</label>
              <input type="text" name="config[empresa_nome]" class="form-control" value="<?= $val('empresa_nome') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">CNPJ</label>
              <input type="text" name="config[empresa_cnpj]" class="form-control" value="<?= $val('empresa_cnpj') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Telefone</label>
              <input type="text" name="config[empresa_telefone]" class="form-control" value="<?= $val('empresa_telefone') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">WhatsApp</label>
              <input type="text" name="config[empresa_whatsapp]" class="form-control" value="<?= $val('empresa_whatsapp') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">E-mail</label>
              <input type="email" name="config[empresa_email]" class="form-control" value="<?= $val('empresa_email') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">CEP</label>
              <input type="text" name="config[empresa_cep]" class="form-control" value="<?= $val('empresa_cep') ?>">
            </div>
            <div class="col-md-7">
              <label class="form-label">Endereço</label>
              <input type="text" name="config[empresa_endereco]" class="form-control" value="<?= $val('empresa_endereco') ?>">
            </div>
            <div class="col-md-2">
              <label class="form-label">Número</label>
              <input type="text" name="config[empresa_numero]" class="form-control" value="<?= $val('empresa_numero') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Bairro</label>
              <input type="text" name="config[empresa_bairro]" class="form-control" value="<?= $val('empresa_bairro') ?>">
            </div>
            <div class="col-md-5">
              <label class="form-label">Cidade</label>
              <input type="text" name="config[empresa_cidade]" class="form-control" value="<?= $val('empresa_cidade') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Estado</label>
              <input type="text" name="config[empresa_estado]" class="form-control" maxlength="2" value="<?= $val('empresa_estado') ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Horário de atendimento</label>
              <input type="text" name="config[empresa_horario]" class="form-control" value="<?= $val('empresa_horario') ?>" placeholder="Seg a Sex: 08h às 18h | Sáb: 08h às 12h">
            </div>

            <div class="col-12"><hr class="my-1"><div class="fw-semibold small text-uppercase text-muted">Menu superior do site</div></div>
            <div class="col-md-6">
              <label class="form-label">Subtítulo da marca (no menu)</label>
              <input type="text" name="config[site_brand_subtitulo]" class="form-control" value="<?= $val('site_brand_subtitulo') ?>" placeholder="Assistência Técnica Especializada">
            </div>
            <div class="col-md-3">
              <label class="form-label">Menu 1 - Nome</label>
              <input type="text" name="config[site_menu_1_label]" class="form-control" value="<?= $val('site_menu_1_label') ?>" placeholder="Serviços">
            </div>
            <div class="col-md-3">
              <label class="form-label">Menu 1 - Link</label>
              <input type="text" name="config[site_menu_1_href]" class="form-control" value="<?= $val('site_menu_1_href') ?>" placeholder="#servicos">
            </div>
            <div class="col-md-3">
              <label class="form-label">Menu 2 - Nome</label>
              <input type="text" name="config[site_menu_2_label]" class="form-control" value="<?= $val('site_menu_2_label') ?>" placeholder="Como funciona">
            </div>
            <div class="col-md-3">
              <label class="form-label">Menu 2 - Link</label>
              <input type="text" name="config[site_menu_2_href]" class="form-control" value="<?= $val('site_menu_2_href') ?>" placeholder="#como-funciona">
            </div>
            <div class="col-md-3">
              <label class="form-label">Menu 3 - Nome</label>
              <input type="text" name="config[site_menu_3_label]" class="form-control" value="<?= $val('site_menu_3_label') ?>" placeholder="Acompanhar OS">
            </div>
            <div class="col-md-3">
              <label class="form-label">Menu 3 - Link</label>
              <input type="text" name="config[site_menu_3_href]" class="form-control" value="<?= $val('site_menu_3_href') ?>" placeholder="#acompanhar">
            </div>
            <div class="col-md-3">
              <label class="form-label">Menu 4 - Nome</label>
              <input type="text" name="config[site_menu_4_label]" class="form-control" value="<?= $val('site_menu_4_label') ?>" placeholder="Contato">
            </div>
            <div class="col-md-3">
              <label class="form-label">Menu 4 - Link</label>
              <input type="text" name="config[site_menu_4_href]" class="form-control" value="<?= $val('site_menu_4_href') ?>" placeholder="#contato">
            </div>
            <div class="col-md-3">
              <label class="form-label">Botão 1 (contorno) - Nome</label>
              <input type="text" name="config[site_menu_cta1_label]" class="form-control" value="<?= $val('site_menu_cta1_label') ?>" placeholder="Área do cliente">
            </div>
            <div class="col-md-3">
              <label class="form-label">Botão 1 - Link</label>
              <input type="text" name="config[site_menu_cta1_href]" class="form-control" value="<?= $val('site_menu_cta1_href') ?>" placeholder="login">
            </div>
            <div class="col-md-3">
              <label class="form-label">Botão 2 (principal) - Nome</label>
              <input type="text" name="config[site_menu_cta2_label]" class="form-control" value="<?= $val('site_menu_cta2_label') ?>" placeholder="Solicitar Orçamento">
            </div>
            <div class="col-md-3">
              <label class="form-label">Botão 2 - Link</label>
              <input type="text" name="config[site_menu_cta2_href]" class="form-control" value="<?= $val('site_menu_cta2_href') ?>" placeholder="#solicitar">
            </div>
            <div class="col-12"><small class="text-muted">Dica: use <code>#secao</code> para rolar na página ou <code>login</code>/<code>consulta</code> para páginas internas.</small></div>

            <div class="col-12"><hr class="my-1"><div class="fw-semibold small text-uppercase text-muted">Texto principal (banner)</div></div>
            <div class="col-md-6">
              <label class="form-label">Frase de destaque (badge)</label>
              <input type="text" name="config[site_hero_badge]" class="form-control" value="<?= $val('site_hero_badge') ?>" placeholder="Atendimento ágil, transparente e com garantia">
            </div>
            <div class="col-md-6">
              <label class="form-label">Título (linha 1)</label>
              <input type="text" name="config[site_hero_titulo]" class="form-control" value="<?= $val('site_hero_titulo') ?>" placeholder="Seu equipamento em boas mãos,">
            </div>
            <div class="col-md-6">
              <label class="form-label">Título (destaque)</label>
              <input type="text" name="config[site_hero_destaque]" class="form-control" value="<?= $val('site_hero_destaque') ?>" placeholder="do diagnóstico à entrega.">
            </div>
            <div class="col-md-6">
              <label class="form-label">Subtítulo</label>
              <input type="text" name="config[site_hero_subtitulo]" class="form-control" value="<?= $val('site_hero_subtitulo') ?>" placeholder="Assistência técnica especializada...">
            </div>
          </div>
          <div class="mt-3">
            <button class="btn btn-primary"><i class="fas fa-floppy-disk me-1"></i> Salvar informações</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card mb-3">
      <div class="card-header"><i class="fas fa-icons me-2 text-primary"></i>Ícones do sistema / site</div>
      <div class="card-body">
        <div class="mb-4">
          <div class="fw-semibold mb-1">Ícone do navegador (favicon)</div>
          <div class="text-muted small mb-2">Aparece na aba/barra do navegador.</div>
          <div class="d-flex align-items-center gap-3 mb-2">
            <?php
              $faviconFs = $favicon ? PUBLIC_PATH . '/' . ltrim((string) $favicon, '/') : '';
              $faviconSrc = ($favicon && is_file($faviconFs)) ? url('public/' . ltrim((string) $favicon, '/')) . '?v=' . filemtime($faviconFs) : '';
            ?>
            <?php if ($faviconSrc !== ''): ?>
              <img src="<?= e($faviconSrc) ?>" alt="Favicon" style="width:48px;height:48px;object-fit:contain;border:1px solid #e5e7eb;border-radius:8px;padding:4px;background:#fff">
            <?php else: ?>
              <div class="text-muted small border rounded p-2">Sem ícone</div>
            <?php endif; ?>
          </div>
          <form method="POST" action="<?= url('site-conteudo/icone') ?>" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap">
            <?= csrf_field() ?>
            <input type="hidden" name="tipo" value="favicon">
            <input type="file" name="icone" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp,image/gif,image/x-icon,image/svg+xml,.ico" required>
            <button class="btn btn-sm btn-outline-primary">Enviar</button>
          </form>
          <?php if ($favicon): ?>
            <form method="POST" action="<?= url('site-conteudo/icone/remover') ?>" class="mt-2" data-confirm="Remover o favicon?">
              <?= csrf_field() ?><input type="hidden" name="tipo" value="favicon">
              <button class="btn btn-sm btn-outline-danger">Remover</button>
            </form>
          <?php endif; ?>
        </div>

        <hr>

        <div>
          <div class="fw-semibold mb-1">Logo do menu superior do site</div>
          <div class="text-muted small mb-2">Aparece no topo da página pública (no lugar do ícone padrão).</div>
          <div class="d-flex align-items-center gap-3 mb-2">
            <?php if ($logoMenu): ?>
              <img src="<?= url('public/' . e($logoMenu)) ?>" alt="Logo menu" style="max-height:56px;max-width:180px;object-fit:contain;border:1px solid #e5e7eb;border-radius:8px;padding:4px;background:#fff">
            <?php elseif ($logoEmpresa): ?>
              <img src="<?= url('public/' . e($logoEmpresa)) ?>" alt="Logo empresa" style="max-height:56px;max-width:180px;object-fit:contain;border:1px solid #e5e7eb;border-radius:8px;padding:4px;background:#fff">
              <span class="small text-muted">(usando logo da empresa)</span>
            <?php else: ?>
              <div class="text-muted small border rounded p-2">Sem logo (usa ícone padrão)</div>
            <?php endif; ?>
          </div>
          <form method="POST" action="<?= url('site-conteudo/icone') ?>" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap">
            <?= csrf_field() ?>
            <input type="hidden" name="tipo" value="logo_menu">
            <input type="file" name="icone" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp,image/gif,image/x-icon,image/svg+xml,.ico" required>
            <button class="btn btn-sm btn-outline-primary">Enviar</button>
          </form>
          <?php if ($logoMenu): ?>
            <form method="POST" action="<?= url('site-conteudo/icone/remover') ?>" class="mt-2" data-confirm="Remover a logo do menu?">
              <?= csrf_field() ?><input type="hidden" name="tipo" value="logo_menu">
              <button class="btn btn-sm btn-outline-danger">Remover</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card mt-3" id="imagens-fundo">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span><i class="fas fa-images me-2 text-primary"></i>Imagens de fundo do banner (hero)</span>
    <span class="text-muted small">As imagens trocam automaticamente no site.</span>
  </div>
  <div class="card-body">
    <form method="POST" action="<?= url('site-conteudo/hero/upload') ?>" enctype="multipart/form-data" class="row g-2 align-items-end mb-3">
      <?= csrf_field() ?>
      <div class="col-md-8">
        <label class="form-label">Adicionar imagens (JPG, PNG, WEBP - máx. 5MB cada)</label>
        <input type="file" name="hero_images[]" class="form-control" accept="image/*" multiple required>
      </div>
      <div class="col-md-4">
        <button class="btn btn-primary w-100"><i class="fas fa-upload me-1"></i> Enviar imagens</button>
      </div>
    </form>

    <?php if (empty($heroImages)): ?>
      <div class="alert alert-light border mb-0">Nenhuma imagem personalizada cadastrada. O site usa a imagem padrão.</div>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($heroImages as $img): ?>
          <div class="col-6 col-md-4 col-xl-3">
            <div class="border rounded overflow-hidden h-100">
              <img src="<?= url('public/' . e($img)) ?>" alt="Fundo" style="width:100%;height:150px;object-fit:cover;display:block">
              <div class="p-2 bg-light">
                <form method="POST" action="<?= url('site-conteudo/hero/remover') ?>" data-confirm="Remover esta imagem de fundo?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="imagem" value="<?= e($img) ?>">
                  <button class="btn btn-sm btn-outline-danger w-100"><i class="fas fa-trash me-1"></i> Remover</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>



