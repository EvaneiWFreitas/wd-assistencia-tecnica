<?php
$q = $q ?? '';
$status = $status ?? '';
$solicitacoes = $solicitacoes ?? [];
$statuses = status_os_list();
?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span><i class="fas fa-globe me-2 text-primary"></i>Solicitações do Site</span>
    <span class="badge bg-primary"><?= count($solicitacoes) ?> registro(s)</span>
  </div>
  <div class="card-body">
    <form class="row g-2 mb-3" method="GET" action="<?= url('solicitacoes') ?>">
      <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Buscar por protocolo, cliente, telefone, e-mail..." value="<?= e($q) ?>">
      </div>
      <div class="col-md-4">
        <select name="status" class="form-select">
          <option value="">Todos os status</option>
          <?php foreach ($statuses as $k => $v): ?>
            <option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($v[0]) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary w-100"><i class="fas fa-search me-1"></i> Filtrar</button>
        <a class="btn btn-outline-secondary" href="<?= url('solicitacoes') ?>">Limpar</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>Protocolo</th>
            <th>Data</th>
            <th>Cliente</th>
            <th>Contato</th>
            <th>Equipamento</th>
            <th>Problema</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($solicitacoes)): ?>
            <tr><td colspan="8" class="text-center text-muted py-4">Nenhuma solicitação recebida pelo site.</td></tr>
          <?php else: foreach ($solicitacoes as $s): $st = status_os_info($s['status'] ?? 'aberta'); ?>
            <tr>
              <td><strong><?= e($s['numero']) ?></strong></td>
              <td class="text-muted small"><?= format_datetime($s['data_abertura']) ?></td>
              <td><?= e($s['cliente_nome']) ?></td>
              <td class="small">
                <div><?= e($s['whatsapp'] ?: $s['telefone'] ?: '-') ?></div>
                <div class="text-muted"><?= e($s['email'] ?: '') ?></div>
              </td>
              <td class="small"><?= e(trim(($s['tipo_equipamento'] ?? '') . ' ' . ($s['marca_nome'] ?? '') . ' ' . ($s['modelo'] ?? ''))) ?: '-' ?></td>
              <td class="small" style="max-width:260px"><?= e(mb_strimwidth((string)($s['defeito_informado'] ?? ''), 0, 80, '...')) ?></td>
              <td><span class="badge bg-<?= e($st['color']) ?>"><?= e($st['label']) ?></span></td>
              <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="<?= url('os/ver/' . $s['id']) ?>" title="Abrir OS"><i class="fas fa-eye"></i></a>
                <?php if ($can('os.gerenciar')): ?>
                  <form method="POST" action="<?= url('solicitacoes/excluir/' . $s['id']) ?>" class="d-inline" data-confirm="Excluir esta solicitação? Esta ação remove a OS vinculada.">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir"><i class="fas fa-trash"></i></button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="fw-bold mb-2"><i class="fas fa-file-pen me-2 text-primary"></i>Cadastro e solicitação de serviço</h6>
        <p class="text-muted small mb-3">Formulário público onde o cliente cadastra dados e solicita atendimento.</p>
        <a href="<?= url('site') ?>#solicitar" target="_blank" class="btn btn-sm btn-outline-primary">Abrir seção no site</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="fw-bold mb-2"><i class="fas fa-calculator me-2 text-primary"></i>Peça seu orçamento</h6>
        <p class="text-muted small mb-3">Chamada principal do site para captação de novos orçamentos.</p>
        <a href="<?= url('site') ?>#inicio" target="_blank" class="btn btn-sm btn-outline-primary">Abrir seção no site</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="fw-bold mb-2"><i class="fas fa-magnifying-glass me-2 text-primary"></i>Consulte o status da sua OS</h6>
        <p class="text-muted small mb-3">Área pública para o cliente acompanhar o andamento do reparo.</p>
        <a href="<?= url('consulta') ?>" target="_blank" class="btn btn-sm btn-outline-primary">Abrir consulta</a>
      </div>
    </div>
  </div>
</div>
