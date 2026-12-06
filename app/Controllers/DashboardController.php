<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class DashboardController extends Controller
{
    public function index(): void
    {
        $hoje = date('Y-m-d');
        $iniMes = date('Y-m-01');
        $iniAno = date('Y-01-01');

        $totalClientes = (int) Database::value('SELECT COUNT(*) FROM clientes WHERE status = 1', [], 0);
        $totalEquipamentos = (int) Database::value('SELECT COUNT(*) FROM equipamentos WHERE status = 1', [], 0);

        $statusCounts = [];
        foreach (Database::select('SELECT status, COUNT(*) qtd FROM ordens_servico GROUP BY status') as $r) {
            $statusCounts[$r['status']] = (int) $r['qtd'];
        }
        $osAbertas = $statusCounts['aberta'] ?? 0;
        $osAndamento = ($statusCounts['em_diagnostico'] ?? 0) + ($statusCounts['em_manutencao'] ?? 0) + ($statusCounts['em_testes'] ?? 0) + ($statusCounts['aguardando_avaliacao'] ?? 0);
        $aguardandoAprovacao = ($statusCounts['aguardando_aprovacao'] ?? 0) + ($statusCounts['orcamento_aprovado'] ?? 0);
        $aguardandoPecas = $statusCounts['aguardando_pecas'] ?? 0;
        $aguardandoRetirada = $statusCounts['aguardando_retirada'] ?? 0;
        $entregues = $statusCounts['entregue'] ?? 0;
        $canceladas = ($statusCounts['cancelada'] ?? 0) + ($statusCounts['sem_conserto'] ?? 0);

        $faturamentoDia = (float) Database::value("SELECT COALESCE(SUM(valor_total),0) FROM ordens_servico WHERE status='entregue' AND DATE(data_entrega) = ?", [$hoje], 0);
        $faturamentoMes = (float) Database::value("SELECT COALESCE(SUM(valor_total),0) FROM ordens_servico WHERE status='entregue' AND DATE(data_entrega) >= ?", [$iniMes], 0);
        $faturamentoAno = (float) Database::value("SELECT COALESCE(SUM(valor_total),0) FROM ordens_servico WHERE status='entregue' AND DATE(data_entrega) >= ?", [$iniAno], 0);

        $despesasMes = (float) Database::value("SELECT COALESCE(SUM(valor_pago),0) FROM contas_pagar WHERE status='pago' AND data_pagamento >= ?", [$iniMes], 0)
            + (float) Database::value("SELECT COALESCE(SUM(valor),0) FROM despesas WHERE data_despesa >= ?", [$iniMes], 0);
        $lucroMes = $faturamentoMes - $despesasMes;

        $contasReceber = (float) Database::value("SELECT COALESCE(SUM(valor - valor_pago),0) FROM contas_receber WHERE status IN ('pendente','parcial')", [], 0);
        $contasPagasMes = (float) Database::value("SELECT COALESCE(SUM(valor_pago),0) FROM contas_pagar WHERE status='pago' AND data_pagamento >= ?", [$iniMes], 0);

        $servicosTop = Database::select(
            "SELECT s.nome, COUNT(*) qtd, COALESCE(SUM(oi.valor_total),0) total
             FROM os_itens oi JOIN servicos s ON s.id = oi.servico_id
             WHERE oi.tipo='servico' GROUP BY s.id, s.nome ORDER BY qtd DESC LIMIT 6"
        );
        $defeitosTop = Database::select(
            "SELECT COALESCE(NULLIF(defeito_informado,''),'Não informado') defeito, COUNT(*) qtd
             FROM ordens_servico GROUP BY defeito ORDER BY qtd DESC LIMIT 6"
        );
        $tecnicosTop = Database::select(
            "SELECT t.nome, COUNT(o.id) qtd, COALESCE(SUM(CASE WHEN o.status='entregue' THEN o.valor_total ELSE 0 END),0) total
             FROM tecnicos t LEFT JOIN ordens_servico o ON o.tecnico_id = t.id
             GROUP BY t.id, t.nome ORDER BY qtd DESC LIMIT 6"
        );
        $ultimas = Database::select(
            "SELECT h.*, o.numero, c.nome AS cliente_nome, u.nome AS usuario_nome
             FROM historico_os h
             JOIN ordens_servico o ON o.id = h.os_id
             JOIN clientes c ON c.id = o.cliente_id
             LEFT JOIN usuarios u ON u.id = h.usuario_id
             ORDER BY h.id DESC LIMIT 8"
        );

        $estoqueBaixo = Database::select('SELECT id, codigo, descricao, quantidade, estoque_minimo FROM pecas WHERE quantidade <= estoque_minimo AND status = 1 ORDER BY quantidade ASC LIMIT 8');
        $garantiasExpirando = (int) Database::value("SELECT COUNT(*) FROM garantias WHERE status='ativa' AND data_vencimento IS NOT NULL AND data_vencimento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)", [], 0);

        // Faturamento dos últimos 6 meses
        $meses = [];
        $faturas = [];
        for ($i = 5; $i >= 0; $i--) {
            $ref = date('Y-m', strtotime("-{$i} months"));
            $meses[] = date('m/Y', strtotime($ref . '-01'));
            $faturas[] = (float) Database::value(
                "SELECT COALESCE(SUM(valor_total),0) FROM ordens_servico WHERE status='entregue' AND DATE_FORMAT(data_entrega,'%Y-%m') = ?",
                [$ref], 0
            );
        }

        $this->view('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'totalClientes' => $totalClientes,
            'totalEquipamentos' => $totalEquipamentos,
            'statusCounts' => $statusCounts,
            'osAbertas' => $osAbertas,
            'osAndamento' => $osAndamento,
            'aguardandoAprovacao' => $aguardandoAprovacao,
            'aguardandoPecas' => $aguardandoPecas,
            'aguardandoRetirada' => $aguardandoRetirada,
            'entregues' => $entregues,
            'canceladas' => $canceladas,
            'faturamentoDia' => $faturamentoDia,
            'faturamentoMes' => $faturamentoMes,
            'faturamentoAno' => $faturamentoAno,
            'despesasMes' => $despesasMes,
            'lucroMes' => $lucroMes,
            'contasReceber' => $contasReceber,
            'contasPagasMes' => $contasPagasMes,
            'servicosTop' => $servicosTop,
            'defeitosTop' => $defeitosTop,
            'tecnicosTop' => $tecnicosTop,
            'ultimas' => $ultimas,
            'estoqueBaixo' => $estoqueBaixo,
            'garantiasExpirando' => $garantiasExpirando,
            'meses' => $meses,
            'faturas' => $faturas,
        ]);
    }

    public function dados(): void
    {
        $this->json(['success' => true, 'timestamp' => date('c')]);
    }
}
