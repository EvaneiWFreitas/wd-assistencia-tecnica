<?php include __DIR__ . '/home_styles.php'; ?>

<div class="topbar">
  <div class="container">
    <div class="row">
      <div class="items">
        <?php if ($tel): ?><span><i class="fa-solid fa-phone"></i><a href="tel:<?= e(preg_replace('/\D+/', '', $tel)) ?>"><?= e($tel) ?></a></span><?php endif; ?>
        <?php if (!empty($empresa['email'])): ?><span class="hide-m"><i class="fa-solid fa-envelope"></i><a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a></span><?php endif; ?>
        <span class="hide-m"><i class="fa-regular fa-clock"></i><?= e($empresa['horario'] ?? 'Seg a Sex: 08h às 18h') ?></span>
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
        <span><?= e($nomeEmpresa) ?><small>Assistência Técnica Especializada</small></span>
      </a>
      <button class="mobile-toggle" id="mobileToggle" aria-label="Abrir menu"><i class="fa-solid fa-bars"></i></button>
      <nav class="nav-links">
        <a href="#servicos">Serviços</a>
        <a href="#como-funciona">Como funciona</a>
        <a href="#acompanhar">Acompanhar OS</a>
        <a href="#contato">Contato</a>
      </nav>
      <div class="nav-cta">
        <a class="btn btn-outline" href="<?= url('login') ?>"><i class="fa-regular fa-user"></i> Área do cliente</a>
        <a class="btn btn-primary" href="#solicitar">Solicitar orçamento</a>
      </div>
    </div>
  </div>
</header>

<section class="hero" id="inicio">
  <?php
    $heroBg = !empty($heroImages) ? $heroImages : [];
    $heroFallback = 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1600&q=80';
  ?>
  <div class="hero-bg-slider" id="heroBgSlider">
    <?php if (!empty($heroBg)): ?>
      <?php foreach ($heroBg as $i => $img): ?>
        <div class="hero-bg-slide <?= $i === 0 ? 'active' : '' ?>" style="background-image:url('<?= e(url('public/' . $img)) ?>')"></div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="hero-bg-slide active" style="background-image:url('<?= e($heroFallback) ?>')"></div>
    <?php endif; ?>
  </div>
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <div class="hero-grid">
      <div>
        <div class="eyebrow"><span></span> <?= e($empresa['hero_badge'] ?? 'Atendimento ágil, transparente e com garantia') ?></div>
        <h1><?= e($empresa['hero_titulo'] ?? 'Seu equipamento em boas mãos,') ?> <span class="accent"><?= e($empresa['hero_destaque'] ?? 'do diagnóstico à entrega.') ?></span></h1>
        <p><?= e($empresa['hero_subtitulo'] ?? 'Assistência técnica especializada em eletrônicos com laudo claro, orçamento sem surpresa e acompanhamento online do seu reparo em cada etapa.') ?></p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="#solicitar"><i class="fa-solid fa-calendar-check"></i> Solicitar atendimento</a>
          <a class="btn btn-light" href="<?= e($waLink) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Falar no WhatsApp</a>
        </div>
        <div class="hero-trust">
          <div><i class="fa-solid fa-shield-halved"></i> Garantia no serviço</div>
          <div><i class="fa-solid fa-magnifying-glass"></i> Diagnóstico técnico</div>
          <div><i class="fa-solid fa-clock"></i> Atualização de status</div>
        </div>
        <?php if (count($heroBg) > 1): ?>
        <div class="hero-dots" id="heroDots">
          <?php foreach ($heroBg as $i => $_img): ?><button type="button" class="hero-dot <?= $i===0?'active':'' ?>" data-slide="<?= $i ?>" aria-label="Imagem <?= $i+1 ?>"></button><?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="hero-card" id="hero-form">
        <h3>Peça seu orçamento</h3>
        <p>Preencha em 1 minuto e nossa equipe retorna com o próximo passo.</p>
        <?php if (!empty($sucesso)): ?>
          <div class="alert-success-box">
            <i class="fa-solid fa-circle-check" style="font-size:34px;color:#1e8a57;margin-bottom:10px"></i>
            <h3>Solicitação recebida!</h3>
            <p>Olá, <?= e($sucesso['nome'] ?? '') ?>. Registramos seu pedido com sucesso.</p>
            <div class="proto">Protocolo: <?= e($sucesso['protocolo'] ?? '-') ?></div>
            <p style="margin-top:14px;font-size:14px">Guarde este número para acompanhar o andamento.</p>
          </div>
        <?php else: ?>
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <strong>Confira os dados:</strong>
              <ul style="margin:8px 0 0;padding-left:18px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
          <?php endif; ?>
          <form class="mini-form" method="POST" action="<?= url('solicitar') ?>">
            <?= csrf_field() ?>
            <div class="field">
              <label for="m_nome">Seu nome *</label>
              <input id="m_nome" name="nome" required value="<?= e($old['nome'] ?? '') ?>" placeholder="Nome completo">
            </div>
            <div class="field">
              <label for="m_tel">WhatsApp / Telefone *</label>
              <input id="m_tel" name="telefone" required value="<?= e($old['telefone'] ?? '') ?>" placeholder="(00) 00000-0000">
            </div>
            <div class="field">
              <label for="m_tipo">Equipamento *</label>
              <select id="m_tipo" name="categoria_id" required>
                <option value="">Selecione o tipo</option>
                <?php foreach ($categorias as $cat): ?>
                  <option value="<?= (int)$cat['id'] ?>" <?= ((string)($old['categoria_id'] ?? '') === (string)$cat['id']) ? 'selected' : '' ?>><?= e($cat['nome']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field">
              <label for="m_defeito">Qual o problema? *</label>
              <textarea id="m_defeito" name="defeito_informado" rows="3" required placeholder="Ex.: não liga, sem imagem, tela piscando..."><?= e($old['defeito_informado'] ?? '') ?></textarea>
            </div>
            <input type="hidden" name="tipo_equipamento" value="<?= e($old['tipo_equipamento'] ?? '') ?>">
            <button type="submit" class="btn btn-primary">Quero atendimento <i class="fa-solid fa-arrow-right"></i></button>
            <div class="note"><i class="fa-solid fa-lock"></i> Seus dados são usados apenas para o atendimento.</div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<div class="trustbar">
  <div class="container">
    <div class="trustbar-grid">
      <div class="trust-item">
        <div class="trust-icon"><i class="fa-solid fa-user-gear"></i></div>
        <div><h4>Equipe técnica qualificada</h4><p>Profissionais experientes em diagnóstico e reparo eletrônico.</p></div>
      </div>
      <div class="trust-item">
        <div class="trust-icon"><i class="fa-solid fa-file-invoice"></i></div>
        <div><h4>Orçamento transparente</h4><p>Você aprova o serviço antes de qualquer execução.</p></div>
      </div>
      <div class="trust-item">
        <div class="trust-icon"><i class="fa-solid fa-shield-heart"></i></div>
        <div><h4>Garantia de serviço</h4><p>Segurança e compromisso após a entrega do equipamento.</p></div>
      </div>
      <div class="trust-item">
        <div class="trust-icon"><i class="fa-solid fa-satellite-dish"></i></div>
        <div><h4>Acompanhamento online</h4><p>Consulte o status da sua OS pelo site, quando quiser.</p></div>
      </div>
    </div>
  </div>
</div>

<section class="section" id="servicos">
  <div class="container">
    <div class="section-head">
      <span class="section-kicker">Nossos serviços</span>
      <h2>Soluções completas para o seu equipamento</h2>
      <p>Do diagnóstico ao reparo, cuidamos de cada detalhe com processo técnico e comunicação clara.</p>
    </div>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-tv"></i></div>
        <h3>TVs e Smart TVs</h3>
        <p>Reparo em LED, LCD, OLED e Smart TVs: sem imagem, sem áudio, não liga, backlight e mais.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-microchip"></i></div>
        <h3>Placas e eletrônicos</h3>
        <p>Manutenção em placas, fontes, monitores e aparelhos eletrônicos com análise técnica precisa.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-stethoscope"></i></div>
        <h3>Diagnóstico especializado</h3>
        <p>Avaliação completa para identificar a causa real do defeito e indicar a melhor solução.</p>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-bolt"></i></div>
        <h3>Manutenção preventiva</h3>
        <p>Limpeza, revisão e cuidados que aumentam a vida útil e evitam falhas inesperadas.</p>
      </div>
    </div>
  </div>
</section>
<?php // continuação da home ?>
<section class="section alt" id="como-funciona">
  <div class="container">
    <div class="section-head">
      <span class="section-kicker">Como funciona</span>
      <h2>Simples, rápido e sem burocracia</h2>
      <p>Você solicita, a gente cuida do resto — com transparência em cada etapa.</p>
    </div>
    <div class="how-grid">
      <div class="step">
        <div class="step-num">1</div>
        <h3>Solicite o atendimento</h3>
        <p>Preencha o formulário ou chame no WhatsApp com os dados do equipamento.</p>
      </div>
      <div class="step">
        <div class="step-num">2</div>
        <h3>Diagnóstico técnico</h3>
        <p>Avaliamos o aparelho e identificamos a causa do problema com precisão.</p>
      </div>
      <div class="step">
        <div class="step-num">3</div>
        <h3>Orçamento e aprovação</h3>
        <p>Você recebe o valor e autoriza o reparo. Sem custos escondidos.</p>
      </div>
      <div class="step">
        <div class="step-num">4</div>
        <h3>Reparo e entrega</h3>
        <p>Executamos o serviço, testamos e entregamos com garantia.</p>
      </div>
    </div>
  </div>
</section>

<section class="band">
  <div class="container">
    <div class="band-grid">
      <div>
        <span class="section-kicker" style="color:#7ec0ff">Por que nos escolher</span>
        <h2>Confiança técnica que você percebe no atendimento</h2>
        <p>Tratamos cada equipamento com cuidado e cada cliente com respeito. Nosso compromisso é resolver com qualidade e clareza.</p>
        <ul class="check-list">
          <li><i class="fa-solid fa-circle-check"></i><span>Laudo e orçamento antes da execução</span></li>
          <li><i class="fa-solid fa-circle-check"></i><span>Peças e componentes de qualidade</span></li>
          <li><i class="fa-solid fa-circle-check"></i><span>Atualização do status do reparo</span></li>
          <li><i class="fa-solid fa-circle-check"></i><span>Garantia sobre o serviço realizado</span></li>
          <li><i class="fa-solid fa-circle-check"></i><span>Atendimento por WhatsApp e presencial</span></li>
          <li><i class="fa-solid fa-circle-check"></i><span>Experiência em diversas marcas e modelos</span></li>
        </ul>
      </div>
      <div class="stat-cards">
        <div class="stat-card">
          <span class="num"><i class="fa-solid fa-screwdriver-wrench" style="font-size:28px;color:#7ec0ff"></i></span>
          <span class="label"><strong style="color:#fff;display:block;margin-bottom:4px;font-size:18px">Especialistas em eletrônicos</strong>Foco em reparos que exigem conhecimento técnico real.</span>
        </div>
        <div class="stat-card">
          <span class="num"><i class="fa-solid fa-comments" style="font-size:28px;color:#7ec0ff"></i></span>
          <span class="label"><strong style="color:#fff;display:block;margin-bottom:4px;font-size:18px">Comunicação clara</strong>Você entende o problema, a solução e o valor antes de aprovar.</span>
        </div>
        <div class="stat-card">
          <span class="num"><i class="fa-solid fa-shield-halved" style="font-size:28px;color:#7ec0ff"></i></span>
          <span class="label"><strong style="color:#fff;display:block;margin-bottom:4px;font-size:18px">Serviço com garantia</strong>Mais tranquilidade depois que o equipamento volta pra você.</span>
        </div>
        <div class="stat-card">
          <span class="num"><i class="fa-solid fa-location-dot" style="font-size:28px;color:#7ec0ff"></i></span>
          <span class="label"><strong style="color:#fff;display:block;margin-bottom:4px;font-size:18px">Atendimento local</strong>Facilidade para trazer e retirar seu aparelho com segurança.</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" id="solicitar">
  <div class="container">
    <div class="request-wrap">
      <div class="request-info">
        <span class="section-kicker">Solicite seu atendimento</span>
        <h2>Resolva o problema do seu aparelho hoje</h2>
        <p>Cadastre sua solicitação online e receba um protocolo para acompanhar tudo. Nossa equipe entra em contato para orientar os próximos passos.</p>

        <ul class="contact-points">
          <?php if ($tel): ?>
          <li>
            <div class="ic"><i class="fa-solid fa-phone"></i></div>
            <div><strong>Telefone / WhatsApp</strong><a href="<?= e($waLink) ?>" target="_blank" rel="noopener"><?= e($tel) ?></a></div>
          </li>
          <?php endif; ?>
          <?php if (!empty($empresa['email'])): ?>
          <li>
            <div class="ic"><i class="fa-solid fa-envelope"></i></div>
            <div><strong>E-mail</strong><a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a></div>
          </li>
          <?php endif; ?>
          <?php if ($enderecoCompleto): ?>
          <li>
            <div class="ic"><i class="fa-solid fa-location-dot"></i></div>
            <div><strong>Endereço</strong><span><?= e($enderecoCompleto) ?></span></div>
          </li>
          <?php endif; ?>
          <li>
            <div class="ic"><i class="fa-regular fa-clock"></i></div>
            <div><strong>Horário de atendimento</strong><span><?= e($empresa['horario'] ?? 'Consulte nossos horários') ?></span></div>
          </li>
        </ul>

        <div class="notice">
          <i class="fa-solid fa-circle-info"></i>
          <div><strong>Dica:</strong> informe o modelo e o defeito com o máximo de detalhes. Isso agiliza o diagnóstico.</div>
        </div>
      </div>

      <div class="form-card">
        <h3>Cadastro e solicitação de serviço</h3>
        <p class="sub">Leva menos de 2 minutos. Os campos com * são obrigatórios.</p>

        <?php if (!empty($sucesso)): ?>
          <div class="alert-success-box">
            <i class="fa-solid fa-circle-check" style="font-size:34px;color:#1e8a57;margin-bottom:10px"></i>
            <h3>Solicitação recebida!</h3>
            <p>Registramos seu pedido. Anote seu protocolo:</p>
            <div class="proto"><?= e($sucesso['protocolo'] ?? '-') ?></div>
            <p style="margin-top:14px;font-size:14px">Use-o para consultar o andamento em <a href="#acompanhar" style="color:var(--wd-blue);font-weight:700">Acompanhar OS</a>.</p>
          </div>
        <?php else: ?>
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <strong>Não foi possível enviar. Verifique:</strong>
              <ul style="margin:8px 0 0;padding-left:18px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
          <?php endif; ?>

          <form method="POST" action="<?= url('solicitar') ?>">
            <?= csrf_field() ?>
            <div class="form-grid">
              <div class="form-divider">Seus dados</div>

              <div class="form-group full">
                <label for="nome">Nome completo *</label>
                <input id="nome" name="nome" required value="<?= e($old['nome'] ?? '') ?>" placeholder="Seu nome">
              </div>

              <div class="form-group">
                <label for="telefone">WhatsApp / Telefone *</label>
                <input id="telefone" name="telefone" required value="<?= e($old['telefone'] ?? '') ?>" placeholder="(00) 00000-0000">
              </div>

              <div class="form-group">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="<?= e($old['email'] ?? '') ?>" placeholder="voce@email.com">
              </div>

              <div class="form-group">
                <label for="cpf_cnpj">CPF (opcional)</label>
                <input id="cpf_cnpj" name="cpf_cnpj" value="<?= e($old['cpf_cnpj'] ?? '') ?>" placeholder="000.000.000-00">
              </div>

              <div class="form-group">
                <label for="cep">CEP</label>
                <input id="cep" name="cep" value="<?= e($old['cep'] ?? '') ?>" placeholder="00000-000" data-cep>
              </div>

              <div class="form-group">
                <label for="endereco">Endereço</label>
                <input id="endereco" name="endereco" value="<?= e($old['endereco'] ?? '') ?>" placeholder="Rua / avenida">
              </div>

              <div class="form-group">
                <label for="numero_end">Número</label>
                <input id="numero_end" name="numero" value="<?= e($old['numero'] ?? '') ?>" placeholder="Nº">
              </div>

              <div class="form-group">
                <label for="bairro">Bairro</label>
                <input id="bairro" name="bairro" value="<?= e($old['bairro'] ?? '') ?>" placeholder="Bairro">
              </div>

              <div class="form-group">
                <label for="cidade">Cidade</label>
                <input id="cidade" name="cidade" value="<?= e($old['cidade'] ?? '') ?>" placeholder="Cidade">
              </div>

              <div class="form-group">
                <label for="estado">Estado</label>
                <input id="estado" name="estado" maxlength="2" value="<?= e($old['estado'] ?? '') ?>" placeholder="UF">
              </div>

              <div class="form-divider">Equipamento e problema</div>

              <div class="form-group">
                <label for="categoria_id">Tipo de equipamento *</label>
                <select id="categoria_id" name="categoria_id" required>
                  <option value="">Selecione</option>
                  <?php foreach ($categorias as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= ((string)($old['categoria_id'] ?? '') === (string)$cat['id']) ? 'selected' : '' ?>><?= e($cat['nome']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group">
                <label for="marca_id">Marca</label>
                <select id="marca_id" name="marca_id">
                  <option value="">Selecione (opcional)</option>
                  <?php foreach ($marcas as $m): ?>
                    <option value="<?= (int)$m['id'] ?>" <?= ((string)($old['marca_id'] ?? '') === (string)$m['id']) ? 'selected' : '' ?>><?= e($m['nome']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group">
                <label for="tipo_equipamento">Descrição do equipamento</label>
                <input id="tipo_equipamento" name="tipo_equipamento" value="<?= e($old['tipo_equipamento'] ?? '') ?>" placeholder="Ex.: TV 50 polegadas">
              </div>

              <div class="form-group">
                <label for="modelo">Modelo</label>
                <input id="modelo" name="modelo" value="<?= e($old['modelo'] ?? '') ?>" placeholder="Modelo do aparelho">
              </div>

              <div class="form-group full">
                <label for="numero_serie">Número de série (opcional)</label>
                <input id="numero_serie" name="numero_serie" value="<?= e($old['numero_serie'] ?? '') ?>" placeholder="Se souber, informe o número de série">
              </div>

              <div class="form-group full">
                <label for="defeito_informado">Descreva o problema *</label>
                <textarea id="defeito_informado" name="defeito_informado" required placeholder="Conte o que está acontecendo: não liga, sem imagem, chiado, tela quebrada, etc."><?= e($old['defeito_informado'] ?? '') ?></textarea>
              </div>

              <div class="form-group full">
                <label for="acessorios_recebidos">Acessórios que acompanha</label>
                <input id="acessorios_recebidos" name="acessorios_recebidos" value="<?= e($old['acessorios_recebidos'] ?? '') ?>" placeholder="Ex.: controle remoto, cabo, base">
              </div>

              <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Enviar solicitação</button>
                <span class="safe"><i class="fa-solid fa-lock"></i> Dados protegidos e usados só para atendimento.</span>
              </div>
            </div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<section class="section alt" id="acompanhar">
  <div class="container">
    <div class="section-head">
      <span class="section-kicker">Acompanhamento</span>
      <h2>Consulte o status da sua ordem de serviço</h2>
      <p>Já abriu uma solicitação? Informe o protocolo para ver o andamento do reparo.</p>
    </div>
    <form class="track-box" method="GET" action="<?= url('consulta') ?>">
      <div class="fg">
        <label for="codigo_os">Número da OS / protocolo</label>
        <input id="codigo_os" name="codigo" placeholder="Ex.: OS00001" required>
      </div>
      <div class="fg">
        <label for="doc_os">CPF/CNPJ (opcional)</label>
        <input id="doc_os" name="documento" placeholder="Para mais segurança">
      </div>
      <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Consultar andamento</button>
    </form>
  </div>
</section>

<section class="section" id="duvidas">
  <div class="container">
    <div class="section-head">
      <span class="section-kicker">Dúvidas frequentes</span>
      <h2>Perguntas rápidas</h2>
      <p>Algumas respostas para te ajudar antes do atendimento.</p>
    </div>
    <div class="faq-list">
      <div class="faq-item">
        <button class="faq-q" type="button">Quanto custa o diagnóstico? <i class="fa-solid fa-chevron-down"></i></button>
        <div class="faq-a">O valor do diagnóstico pode variar conforme o tipo de equipamento. Entre em contato ou envie sua solicitação que informamos as condições antes de qualquer procedimento.</div>
      </div>
      <div class="faq-item">
        <button class="faq-q" type="button">O serviço tem garantia? <i class="fa-solid fa-chevron-down"></i></button>
        <div class="faq-a">Sim. Os serviços realizados possuem garantia sobre o reparo executado, conforme as condições informadas na ordem de serviço.</div>
      </div>
      <div class="faq-item">
        <button class="faq-q" type="button">Preciso levar o aparelho até a loja? <i class="fa-solid fa-chevron-down"></i></button>
        <div class="faq-a">Na maioria dos casos, sim. Após a solicitação, nossa equipe orienta o melhor jeito de trazer o equipamento com segurança.</div>
      </div>
      <div class="faq-item">
        <button class="faq-q" type="button">Como acompanho meu reparo? <i class="fa-solid fa-chevron-down"></i></button>
        <div class="faq-a">Ao registrar a solicitação você recebe um protocolo. Com ele, é só consultar na área "Acompanhar OS" aqui no site.</div>
      </div>
    </div>
  </div>
</section>

<section class="cta-band" id="contato">
  <div class="container">
    <div class="cta-row">
      <div>
        <h2>Pronto para consertar seu equipamento?</h2>
        <p>Fale com a <?= e($nomeEmpresa) ?> e receba atendimento técnico de confiança.</p>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn-light" href="<?= e($waLink) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Chamar no WhatsApp</a>
        <a class="btn btn-outline" style="border-color:rgba(255,255,255,.5);color:#fff;background:transparent" href="#solicitar"><i class="fa-solid fa-calendar-check"></i> Solicitar atendimento</a>
      </div>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="brand">
          <?php if (!empty($logoMenu)): ?>
            <img src="<?= url('public/' . e($logoMenu)) ?>" alt="<?= e($nomeEmpresa) ?>" class="brand-logo">
          <?php else: ?>
            <span class="brand-mark"><i class="fa-solid fa-screwdriver-wrench"></i></span>
          <?php endif; ?>
          <span><?= e($nomeEmpresa) ?><small>Assistência Técnica</small></span>
        </div>
        <p>Assistência técnica especializada em eletrônicos, com diagnóstico honesto, reparo de qualidade e atendimento próximo ao cliente.</p>
      </div>
      <div>
        <h4>Navegação</h4>
        <ul>
          <li><a href="#servicos">Serviços</a></li>
          <li><a href="#como-funciona">Como funciona</a></li>
          <li><a href="#solicitar">Solicitar atendimento</a></li>
          <li><a href="#acompanhar">Acompanhar OS</a></li>
          <li><a href="<?= url('login') ?>">Área restrita</a></li>
        </ul>
      </div>
      <div>
        <h4>Serviços</h4>
        <ul>
          <li><a href="#solicitar">Conserto de TVs</a></li>
          <li><a href="#solicitar">Smart TVs</a></li>
          <li><a href="#solicitar">Placas e fontes</a></li>
          <li><a href="#solicitar">Diagnóstico técnico</a></li>
        </ul>
      </div>
      <div>
        <h4>Contato</h4>
        <ul class="footer-contact">
          <?php if ($tel): ?><li><i class="fa-solid fa-phone"></i><a href="<?= e($waLink) ?>" target="_blank" rel="noopener"><?= e($tel) ?></a></li><?php endif; ?>
          <?php if (!empty($empresa['email'])): ?><li><i class="fa-solid fa-envelope"></i><a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a></li><?php endif; ?>
          <?php if ($enderecoCompleto): ?><li><i class="fa-solid fa-location-dot"></i><span><?= e($enderecoCompleto) ?></span></li><?php endif; ?>
          <li><i class="fa-regular fa-clock"></i><span><?= e($empresa['horario'] ?? '') ?></span></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= e($nomeEmpresa) ?>. Todos os direitos reservados.</span>
      <span>Atendimento profissional para seus eletrônicos.</span>
    </div>
  </div>
</footer>

<a class="wa-float" href="<?= e($waLink) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>

<script>
(function(){
  var toggle = document.getElementById('mobileToggle');
  var nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function(){ nav.classList.toggle('open'); });
    nav.querySelectorAll('.nav-links a').forEach(function(a){ a.addEventListener('click', function(){ nav.classList.remove('open'); }); });
  }
  document.querySelectorAll('.faq-q').forEach(function(btn){
    btn.addEventListener('click', function(){
      var item = btn.closest('.faq-item');
      var wasOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(function(i){ i.classList.remove('open'); });
      if (!wasOpen) item.classList.add('open');
    });
  });
  // CEP autofill
  var cep = document.querySelector('[data-cep]');
  if (cep) {
    cep.addEventListener('blur', function(){
      var v = cep.value.replace(/\D/g,'');
      if (v.length !== 8) return;
      fetch('https://viacep.com.br/ws/' + v + '/json/').then(function(r){return r.json()}).then(function(d){
        if (d.erro) return;
        var set = function(id,val){ var el=document.getElementById(id); if(el && !el.value) el.value=val||''; };
        set('endereco', d.logradouro); set('bairro', d.bairro); set('cidade', d.localidade); set('estado', d.uf);
      }).catch(function(){});
    });
  }
  // smooth anchor offset for sticky header
  document.querySelectorAll('a[href^="#"]').forEach(function(a){
    a.addEventListener('click', function(e){
      var id = a.getAttribute('href');
      if (!id || id === '#') return;
      var el = document.querySelector(id);
      if (!el) return;
      e.preventDefault();
      var top = el.getBoundingClientRect().top + window.scrollY - 90;
      window.scrollTo({top: top, behavior: 'smooth'});
    });
  });

  // hero background slider
  var slides = Array.prototype.slice.call(document.querySelectorAll('.hero-bg-slide'));
  var dots = Array.prototype.slice.call(document.querySelectorAll('.hero-dot'));
  var current = 0;
  var timer = null;
  function goSlide(n){
    if (!slides.length) return;
    current = (n + slides.length) % slides.length;
    slides.forEach(function(s,i){ s.classList.toggle('active', i === current); });
    dots.forEach(function(d,i){ d.classList.toggle('active', i === current); });
  }
  function startSlider(){
    if (slides.length <= 1) return;
    timer = setInterval(function(){ goSlide(current + 1); }, 5000);
  }
  dots.forEach(function(d){ d.addEventListener('click', function(){ goSlide(parseInt(d.dataset.slide,10)||0); if(timer){clearInterval(timer); startSlider();} }); });
  startSlider();
})();
</script>
