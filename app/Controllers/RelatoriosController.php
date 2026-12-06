<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class RelatoriosController extends Controller
{
    private array $tipos = [
        'os'                 => 'Ordens de Serviço',
        'financeiro-receber' => 'Contas a Receber',
        'financeiro-pagar'   => 'Contas a Pagar',
        'estoque'            => 'Estoque de Peças',
        'clientes'           => 'Clientes',
        'tecnicos'           => 'Desempenho de Técnicos',
        'garantias'          => 'Garantias',
        'orcamentos'         => 'Orçamentos',
    ];

    public function index(): void
    {
        $this->view('relatorios/index', [
            'pageTitle' => 'Relatórios',
            'tipos' => $this->tipos,
        ]);
    }

    public function gerar($tipo): void
    {
        if (!isset($this->tipos[$tipo])) { $this->flashError('Relatório inválido.'); $this->redirect('relatorios'); }
        $de = $_GET['de'] ?? date('Y-m-01');
        $ate = $_GET['ate'] ?? date('Y-m-d');
        $data = $this->dataset($tipo, $de, $ate);
        $this->view('relatorios/show', [
            'pageTitle' => $data['titulo'],
            'tipo' => $tipo,
            'titulo' => $data['titulo'],
            'colunas' => $data['colunas'],
            'linhas' => $data['linhas'],
            'resumo' => $data['resumo'] ?? [],
            'de' => $de,
            'ate' => $ate,
        ]);
    }

    public function exportar($tipo): void
    {
        if (!isset($this->tipos[$tipo])) { $this->flashError('Relatório inválido.'); $this->redirect('relatorios'); }
        $de = $_GET['de'] ?? date('Y-m-01');
        $ate = $_GET['ate'] ?? date('Y-m-d');
        $data = $this->dataset($tipo, $de, $ate);

        $filename = 'relatorio-' . $tipo . '-' . date('Ymd-His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, array_values($data['colunas']), ';');
        foreach ($data['linhas'] as $row) {
            $line = [];
            foreach (array_keys($data['colunas']) as $key) {
                $line[] = $row[$key] ?? '';
            }
            fputcsv($out, $line, ';');
        }
        fclose($out);
        exit;
    }

    private function dataset(string $tipo, string $de, string $ate): array
    {
        switch ($tipo) {
            case 'os':
                $linhas = Database::select(
                    "SELECT o.numero, DATE(o.data_abertura) AS abertura, c.nome AS cliente,
                            COALESCE(t.nome,'-') AS tecnico, o.status, o.valor_total
                     FROM ordens_servico o JOIN clientes c ON c.id = o.cliente_id
                     LEFT JOIN tecnicos t ON t.id = o.tecnico_id
                     WHERE DATE(o.data_abertura) BETWEEN ? AND ? ORDER BY o.id DESC",
                    [$de, $ate]
                );
                $resumo = ['Quantidade' => count($linhas), 'Total' => money(array_sum(array_column($linhas, 'valor_total')))];
                return [
                    'titulo' => 'Ordens de Serviço (' . format_date($de) . ' a ' . format_date($ate) . ')',
                    'colunas' => ['numero' => 'Nº OS', 'abertura' => 'Abertura', 'cliente' => 'Cliente', 'tecnico' => 'Técnico', 'status' => 'Status', 'valor_total' => 'Valor'],
                    'linhas' => $linhas,
                    'resumo' => $resumo,
                ];

            case 'financeiro-receber':
                $linhas = Database::select(
                    "SELECT cr.descricao, COALESCE(c.nome,'-') AS cliente, cr.data_vencimento, cr.valor, cr.valor_pago, cr.status
                     FROM contas_receber cr LEFT JOIN clientes c ON c.id = cr.cliente_id
                     WHERE (cr.data_vencimento BETWEEN ? AND ?) OR (cr.data_pagamento BETWEEN ? AND ?) ORDER BY cr.id DESC",
                    [$de, $ate, $de, $ate]
                );
                return [
                    'titulo' => 'Contas a Receber',
                    'colunas' => ['descricao' => 'Descrição', 'cliente' => 'Cliente', 'data_vencimento' => 'Vencimento', 'valor' => 'Valor', 'valor_pago' => 'Pago', 'status' => 'Status'],
                    'linhas' => $linhas,
                    'resumo' => ['Total' => money(array_sum(array_column($linhas, 'valor'))), 'Recebido' => money(array_sum(array_column($linhas, 'valor_pago')))],
                ];

            case 'financeiro-pagar':
                $linhas = Database::select(
                    "SELECT cp.descricao, COALESCE(f.nome,'-') AS fornecedor, cp.categoria, cp.data_vencimento, cp.valor, cp.valor_pago, cp.status
                     FROM contas_pagar cp LEFT JOIN fornecedores f ON f.id = cp.fornecedor_id
                     WHERE (cp.data_vencimento BETWEEN ? AND ?) OR (cp.data_pagamento BETWEEN ? AND ?) ORDER BY cp.id DESC",
                    [$de, $ate, $de, $ate]
                );
                return [
                    'titulo' => 'Contas a Pagar',
                    'colunas' => ['descricao' => 'Descrição', 'fornecedor' => 'Fornecedor', 'categoria' => 'Categoria', 'data_vencimento' => 'Vencimento', 'valor' => 'Valor', 'valor_pago' => 'Pago', 'status' => 'Status'],
                    'linhas' => $linhas,
                    'resumo' => ['Total' => money(array_sum(array_column($linhas, 'valor'))), 'Pago' => money(array_sum(array_column($linhas, 'valor_pago')))],
                ];

            case 'estoque':
                $linhas = Database::select(
                    'SELECT p.codigo, p.descricao, COALESCE(c.nome,"-") AS categoria, p.quantidade, p.estoque_minimo, p.custo_aquisicao, p.preco_venda,
                            (p.quantidade * p.custo_aquisicao) AS valor_custo
                     FROM pecas p LEFT JOIN categorias_pecas c ON c.id = p.categoria_id ORDER BY p.descricao'
                );
                return [
                    'titulo' => 'Estoque de Peças',
                    'colunas' => ['codigo' => 'Código', 'descricao' => 'Descrição', 'categoria' => 'Categoria', 'quantidade' => 'Qtd', 'estoque_minimo' => 'Mín.', 'custo_aquisicao' => 'Custo', 'preco_venda' => 'Venda', 'valor_custo' => 'Valor em estoque'],
                    'linhas' => $linhas,
                    'resumo' => ['Itens' => count($linhas), 'Valor total (custo)' => money(array_sum(array_column($linhas, 'valor_custo')))],
                ];

            case 'clientes':
                $linhas = Database::select(
                    'SELECT c.codigo, c.nome, c.tipo, c.cpf_cnpj, c.telefone, c.cidade, c.estado,
                            (SELECT COUNT(*) FROM equipamentos e WHERE e.cliente_id = c.id) AS equipamentos,
                            (SELECT COUNT(*) FROM ordens_servico o WHERE o.cliente_id = c.id) AS ordens
                     FROM clientes c ORDER BY c.nome'
                );
                return [
                    'titulo' => 'Clientes',
                    'colunas' => ['codigo' => 'Código', 'nome' => 'Nome', 'tipo' => 'Tipo', 'cpf_cnpj' => 'CPF/CNPJ', 'telefone' => 'Telefone', 'cidade' => 'Cidade', 'estado' => 'UF', 'equipamentos' => 'Equip.', 'ordens' => 'OS'],
                    'linhas' => $linhas,
                    'resumo' => ['Total de clientes' => count($linhas)],
                ];

            case 'tecnicos':
                $linhas = Database::select(
                    "SELECT t.nome, t.situacao, t.especialidade,
                            (SELECT COUNT(*) FROM ordens_servico o WHERE o.tecnico_id = t.id) AS total_os,
                            (SELECT COUNT(*) FROM ordens_servico o WHERE o.tecnico_id = t.id AND o.status = 'entregue') AS entregues,
                            (SELECT COALESCE(SUM(o.valor_total),0) FROM ordens_servico o WHERE o.tecnico_id = t.id AND o.status = 'entregue') AS faturado,
                            (SELECT COALESCE(SUM(o.valor_total),0) FROM ordens_servico o WHERE o.tecnico_id = t.id AND o.status = 'entregue') * (t.comissao_percentual/100) AS comissao
                     FROM tecnicos t ORDER BY faturado DESC"
                );
                return [
                    'titulo' => 'Desempenho de Técnicos',
                    'colunas' => ['nome' => 'Técnico', 'situacao' => 'Situação', 'especialidade' => 'Especialidade', 'total_os' => 'OS', 'entregues' => 'Entregues', 'faturado' => 'Faturado', 'comissao' => 'Comissão'],
                    'linhas' => $linhas,
                ];

            case 'garantias':
                $linhas = Database::select(
                    'SELECT g.numero_os, COALESCE(c.nome,"-") AS cliente, g.data_entrega, g.prazo_dias, g.data_vencimento, g.status
                     FROM garantias g LEFT JOIN clientes c ON c.id = g.cliente_id ORDER BY g.id DESC'
                );
                return [
                    'titulo' => 'Garantias',
                    'colunas' => ['numero_os' => 'OS', 'cliente' => 'Cliente', 'data_entrega' => 'Entrega', 'prazo_dias' => 'Prazo (dias)', 'data_vencimento' => 'Vencimento', 'status' => 'Status'],
                    'linhas' => $linhas,
                ];

            case 'orcamentos':
                $linhas = Database::select(
                    'SELECT o.numero, COALESCE(os.numero,"-") AS os_numero, c.nome AS cliente, o.validade, o.status, o.valor_total
                     FROM orcamentos o JOIN clientes c ON c.id = o.cliente_id
                     LEFT JOIN ordens_servico os ON os.id = o.os_id
                     WHERE DATE(o.criado_em) BETWEEN ? AND ? ORDER BY o.id DESC',
                    [$de, $ate]
                );
                return [
                    'titulo' => 'Orçamentos',
                    'colunas' => ['numero' => 'Orçamento', 'os_numero' => 'OS', 'cliente' => 'Cliente', 'validade' => 'Validade', 'status' => 'Status', 'valor_total' => 'Total'],
                    'linhas' => $linhas,
                    'resumo' => ['Quantidade' => count($linhas), 'Total' => money(array_sum(array_column($linhas, 'valor_total')))],
                ];
        }
        return ['titulo' => 'Relatório', 'colunas' => [], 'linhas' => []];
    }
}
