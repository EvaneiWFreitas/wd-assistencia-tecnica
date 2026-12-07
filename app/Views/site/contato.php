<?php include __DIR__ . '/_header.php'; ?>

<section class="section" style="padding-top:56px">
  <div class="container">
    <div class="request-wrap">
      <div class="request-info">
        <span class="section-kicker">Contato</span>
        <h2>Fale com a <?= e($nomeEmpresa) ?></h2>
        <p>Tire dúvidas, peça um orçamento ou acompanhe seu atendimento. Estamos prontos para ajudar.</p>
        <ul class="contact-points">
          <?php if (!empty($tel)): ?>
          <li><div class="ic"><i class="fa-solid fa-phone"></i></div><div><strong>Telefone / WhatsApp</strong><a href="<?= e($waLink) ?>" target="_blank" rel="noopener"><?= e($tel) ?></a></div></li>
          <?php endif; ?>
          <?php if (!empty($empresa['email'])): ?>
          <li><div class="ic"><i class="fa-solid fa-envelope"></i></div><div><strong>E-mail</strong><a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a></div></li>
          <?php endif; ?>
          <?php if (!empty($enderecoCompleto)): ?>
          <li><div class="ic"><i class="fa-solid fa-location-dot"></i></div><div><strong>Endereço</strong><span><?= e($enderecoCompleto) ?></span></div></li>
          <?php endif; ?>
          <li><div class="ic"><i class="fa-regular fa-clock"></i></div><div><strong>HorÃ¡rio de atendimento</strong><span><?= e($empresa['horario'] ?? 'Consulte nossos horÃ¡rios') ?></span></div></li>
        </ul>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <a class="btn btn-primary" href="<?= e($waLink) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Chamar no WhatsApp</a>
          <a class="btn btn-outline" href="<?= url('site') ?>#solicitar">Solicitar Orçamento</a>
        </div>
      </div>

      <div class="form-card">
        <h3>Envie uma solicitação</h3>
                <p class="sub">Se preferir, cadastre seu pedido por aqui e retornaremos.</p>
        <?php if (!empty($sucesso)): ?>
          <div class="alert-success" style="margin:12px 0"><i class="fa-solid fa-circle-check"></i><div>Solicitação enviada! Protocolo: <strong><?= e($sucesso['protocolo'] ?? '') ?></strong></div></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
          <div class="alert-error" style="margin:12px 0"><?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?></div>
        <?php endif; ?>
        <form method="POST" action="<?= url('solicitar') ?>">
          <?= csrf_field() ?>
          <div class="form-grid">
            <div class="form-group full"><label for="nome">Nome completo *</label><input id="nome" name="nome" required placeholder="Seu nome"></div>
            <div class="form-group"><label for="telefone">WhatsApp / Telefone *</label><input id="telefone" name="telefone" required placeholder="(00) 00000-0000"></div>
            <div class="form-group"><label for="email">E-mail</label><input id="email" name="email" type="email" placeholder="voce@email.com"></div>
            <div class="form-group full"><label for="categoria_id">Tipo de equipamento *</label>
              <select id="categoria_id" name="categoria_id" required>
                <option value="">Selecione</option>
                <?php foreach (($categorias ?? []) as $cat): ?><option value="<?= (int)$cat['id'] ?>"><?= e($cat['nome']) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="form-group full"><label for="defeito_informado">Descreva o problema *</label><textarea id="defeito_informado" name="defeito_informado" required placeholder="Conte o que estÃ¡ acontecendo..."></textarea></div>
            <div class="form-actions"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Enviar solicitação</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/_footer.php'; ?>


