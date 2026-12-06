<?php $estados = ['AC'=>'Acre','AL'=>'Alagoas','AP'=>'Amapá','AM'=>'Amazonas','BA'=>'Bahia','CE'=>'Ceará','DF'=>'Distrito Federal','ES'=>'Espírito Santo','GO'=>'Goiás','MA'=>'Maranhão','MT'=>'Mato Grosso','MS'=>'Mato Grosso do Sul','MG'=>'Minas Gerais','PA'=>'Pará','PB'=>'Paraíba','PR'=>'Paraná','PE'=>'Pernambuco','PI'=>'Piauí','RJ'=>'Rio de Janeiro','RN'=>'Rio Grande do Norte','RS'=>'Rio Grande do Sul','RO'=>'Rondônia','RR'=>'Roraima','SC'=>'Santa Catarina','SP'=>'São Paulo','SE'=>'Sergipe','TO'=>'Tocantins']; ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-id-card me-2 text-primary"></i>Dados do cliente</span>
                <a href="<?= url('clientes/editar/' . $cliente['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen"></i></a>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <?php if (!empty($cliente['foto'])): ?>
                        <a href="<?= url('public/' . $cliente['foto']) ?>" target="_blank"><img src="<?= url('public/' . $cliente['foto']) ?>" alt="Foto do cliente" class="rounded" style="height:72px;width:72px;object-fit:cover"></a>
                    <?php else: ?>
                        <span class="d-inline-flex align-items-center justify-content-center bg-secondary-subtle text-secondary rounded" style="height:72px;width:72px"><i class="fas fa-user fa-2x"></i></span>
                    <?php endif; ?>
                    <div>
                        <h5 class="mb-1"><?= e($cliente['nome']) ?></h5>
                        <div class="text-muted small"><?= e($cliente['codigo']) ?> · <?= $cliente['tipo'] === 'PJ' ? 'Pessoa Jurídica' : 'Pessoa Física' ?></div>
                    </div>
                </div>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><i class="fas fa-id-badge me-2 text-muted"></i><?= e(format_document($cliente['cpf_cnpj'])) ?></li>
                    <?php if ($cliente['rg_ie']): ?><li class="mb-2"><i class="fas fa-hashtag me-2 text-muted"></i><?= e($cliente['rg_ie']) ?></li><?php endif; ?>
                    <?php if ($cliente['telefone']): ?><li class="mb-2"><i class="fas fa-phone me-2 text-muted"></i><?= e(format_phone($cliente['telefone'])) ?></li><?php endif; ?>
                    <?php if ($cliente['whatsapp']): ?><li class="mb-2"><i class="fab fa-whatsapp me-2 text-success"></i><?= e(format_phone($cliente['whatsapp'])) ?></li><?php endif; ?>
                    <?php if ($cliente['email']): ?><li class="mb-2"><i class="fas fa-envelope me-2 text-muted"></i><?= e($cliente['email']) ?></li><?php endif; ?>
                    <?php if ($cliente['endereco']): ?>
                        <li class="mb-2"><i class="fas fa-location-dot me-2 text-muted"></i>
                            <?= e($cliente['endereco']) ?>, <?= e($cliente['numero']) ?>
                            <?= $cliente['bairro'] ? ' - ' . e($cliente['bairro']) : '' ?><br>
                            <span class="ms-4"><?= e($cliente['cidade']) ?>/<?= e($cliente['estado']) ?> <?= $cliente['cep'] ? '- ' . e($cliente['cep']) : '' ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if ($cliente['data_nascimento']): ?><li class="mb-2"><i class="fas fa-cake-candles me-2 text-muted"></i><?= format_date($cliente['data_nascimento']) ?></li><?php endif; ?>
                    <li class="mb-2"><i class="fas fa-calendar-plus me-2 text-muted"></i>Cadastrado em <?= format_date($cliente['criado_em']) ?></li>
                </ul>
                <?php if ($cliente['observacoes']): ?>
                    <hr><p class="small mb-0 text-muted"><?= nl2br(e($cliente['observacoes'])) ?></p>
                <?php endif; ?>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="<?= url('os/cadastro?cliente_id=' . $cliente['id']) ?>" class="btn btn-sm btn-primary w-100"><i class="fas fa-plus me-1"></i> Nova OS</a>
                <a href="<?= url('equipamentos/cadastro?cliente_id=' . $cliente['id']) ?>" class="btn btn-sm btn-outline-primary w-100"><i class="fas fa-tv me-1"></i> Novo equip.</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-tv me-2 text-primary"></i>Equipamentos (<?= count($equipamentos) ?>)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Código</th><th>Categoria</th><th>Marca/Modelo</th><th>Série</th><th class="text-end">Ações</th></tr></thead>
                        <tbody>
                        <?php if (empty($equipamentos)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Nenhum equipamento.</td></tr>
                        <?php else: foreach ($equipamentos as $eq): ?>
                            <tr>
                                <td><?= e($eq['codigo']) ?></td>
                                <td><?= e($eq['categoria_nome'] ?? '-') ?></td>
                                <td><?= e(trim(($eq['marca_id'] ?: '') . ' ' . ($eq['modelo'] ?? ''))) ?: '-' ?></td>
                                <td><?= e($eq['numero_serie'] ?: '-') ?></td>
                                <td class="text-end"><a href="<?= url('equipamentos/ver/' . $eq['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fas fa-file-lines me-2 text-primary"></i>Histórico de Ordens de Serviço (<?= count($ordens) ?>)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Nº</th><th>Abertura</th><th>Técnico</th><th>Status</th><th class="text-end">Total</th><th></th></tr></thead>
                        <tbody>
                        <?php if (empty($ordens)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">Nenhuma OS.</td></tr>
                        <?php else: foreach ($ordens as $o): $info = status_os_info($o['status']); ?>
                            <tr>
                                <td><a href="<?= url('os/ver/' . $o['id']) ?>"><?= e($o['numero']) ?></a></td>
                                <td><?= format_date($o['data_abertura']) ?></td>
                                <td><?= e($o['tecnico_nome'] ?: '-') ?></td>
                                <td><span class="badge bg-<?= $info['color'] ?> badge-status"><?= e($info['label']) ?></span></td>
                                <td class="text-end"><?= money($o['valor_total']) ?></td>
                                <td class="text-end"><a href="<?= url('os/ver/' . $o['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
