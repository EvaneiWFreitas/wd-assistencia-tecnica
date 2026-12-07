<?php include __DIR__ . '/_header.php'; ?>

<section class="section alt" style="padding-top:56px">
  <div class="container">
    <div class="section-head">
      <span class="section-kicker">Acompanhamento</span>
      <h2>Consulte o status da sua ordem de serviço</h2>
      <p>Informe o protocolo/OS para ver o andamento do seu atendimento.</p>
    </div>
    <form class="track-box" method="GET" action="<?= url('consulta') ?>" style="max-width:980px;margin:0 auto">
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
    <p style="text-align:center;color:#6b7a8d;margin-top:16px;font-size:14px">Não tem o protocolo? <a href="<?= url('site') ?>#solicitar" style="color:#1a73e8;font-weight:700">Solicite um atendimento</a>.</p>
  </div>
</section>

<?php include __DIR__ . '/_footer.php'; ?>
