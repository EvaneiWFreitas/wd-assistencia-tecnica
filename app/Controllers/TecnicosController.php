<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Upload;

class TecnicosController extends Controller
{
    public function index(): void
    {
        $tecnicos = Database::select(
            "SELECT t.*,
                (SELECT COUNT(*) FROM ordens_servico o WHERE o.tecnico_id = t.id) AS total_os,
                (SELECT COUNT(*) FROM ordens_servico o WHERE o.tecnico_id = t.id AND o.status = 'entregue') AS total_entregues,
                (SELECT COALESCE(SUM(o.valor_total),0) FROM ordens_servico o WHERE o.tecnico_id = t.id AND o.status = 'entregue') AS total_valor
             FROM tecnicos t ORDER BY t.nome"
        );
        $this->view('tecnicos/index', ['pageTitle' => 'Técnicos', 'tecnicos' => $tecnicos]);
    }

    public function create(): void
    {
        $this->view('tecnicos/form', ['pageTitle' => 'Novo Técnico', 'tecnico' => null, 'errors' => $this->errors()]);
    }

    public function edit($id): void
    {
        $tecnico = Database::first('SELECT * FROM tecnicos WHERE id = ?', [$id]);
        if (!$tecnico) { $this->flashError('Técnico não encontrado.'); $this->redirect('tecnicos'); }
        $this->view('tecnicos/form', ['pageTitle' => 'Editar Técnico', 'tecnico' => $tecnico, 'errors' => $this->errors()]);
    }

    public function show($id): void
    {
        $id = (int) $id;
        $tecnico = Database::first('SELECT * FROM tecnicos WHERE id = ?', [$id]);
        if (!$tecnico) { $this->flashError('Técnico não encontrado.'); $this->redirect('tecnicos'); }
        $ordens = Database::select(
            'SELECT o.*, c.nome AS cliente_nome FROM ordens_servico o
             JOIN clientes c ON c.id = o.cliente_id
             WHERE o.tecnico_id = ? ORDER BY o.id DESC',
            [$id]
        );
        $totais = Database::first(
            "SELECT COUNT(*) AS total_os,
                    SUM(CASE WHEN o.status = 'entregue' THEN 1 ELSE 0 END) AS total_entregues,
                    COALESCE(SUM(CASE WHEN o.status = 'entregue' THEN o.valor_total ELSE 0 END), 0) AS total_valor
             FROM ordens_servico o WHERE o.tecnico_id = ?",
            [$id]
        );
        $this->view('tecnicos/show', [
            'pageTitle' => 'Técnico: ' . $tecnico['nome'],
            'tecnico' => $tecnico,
            'ordens' => $ordens,
            'totais' => $totais ?: ['total_os' => 0, 'total_entregues' => 0, 'total_valor' => 0],
        ]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'nome' => trim($_POST['nome'] ?? ''),
            'cpf' => trim($_POST['cpf'] ?? ''),
            'telefone' => trim($_POST['telefone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'endereco' => trim($_POST['endereco'] ?? ''),
            'especialidade' => trim($_POST['especialidade'] ?? ''),
            'data_contratacao' => ($_POST['data_contratacao'] ?? '') ?: null,
            'situacao' => ($_POST['situacao'] ?? 'ativo') === 'inativo' ? 'inativo' : 'ativo',
            'comissao_percentual' => (float) str_replace(',', '.', $_POST['comissao_percentual'] ?? '0'),
            'observacoes' => trim($_POST['observacoes'] ?? ''),
        ];

        if (!empty($_FILES['foto']['name'])) {
            try {
                $path = Upload::store($_FILES['foto'], 'tecnicos');
                if ($path) {
                    if ($id) {
                        $exist = Database::first('SELECT foto FROM tecnicos WHERE id = ?', [$id]);
                        if ($exist && $exist['foto']) {
                            Upload::delete($exist['foto']);
                        }
                    }
                    $data['foto'] = $path;
                }
            } catch (\Throwable $e) {
                $this->flashWarning('A foto não pôde ser enviada: ' . $e->getMessage());
            }
        }
        $errors = [];
        if ($data['nome'] === '') $errors[] = 'Informe o nome do técnico.';
        if ($errors) {
            $this->withErrors($errors, $_POST);
            $this->redirect($id ? 'tecnicos/editar/' . $id : 'tecnicos/cadastro');
        }
        if ($id) {
            $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
            $params = array_values($data);
            $params[] = $id;
            Database::execute("UPDATE tecnicos SET {$sets} WHERE id = ?", $params);
            Audit::log('editar', 'tecnicos', $id, 'Técnico atualizado: ' . $data['nome']);
            $this->flashSuccess('Técnico atualizado.');
        } else {
            $cols = array_keys($data);
            $newId = Database::insert('INSERT INTO tecnicos (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($data));
            Audit::log('criar', 'tecnicos', $newId, 'Técnico criado: ' . $data['nome']);
            $this->flashSuccess('Técnico cadastrado.');
        }
        $this->redirect('tecnicos');
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $os = (int) Database::value('SELECT COUNT(*) FROM ordens_servico WHERE tecnico_id = ?', [$id], 0);
        if ($os > 0) {
            $this->flashError('Não é possível excluir: técnico possui ordens de serviço vinculadas.');
            $this->redirect('tecnicos');
        }
        $t = Database::first('SELECT foto FROM tecnicos WHERE id = ?', [$id]);
        Database::execute('DELETE FROM tecnicos WHERE id = ?', [$id]);
        if ($t && $t['foto']) {
            Upload::delete($t['foto']);
        }
        Audit::log('excluir', 'tecnicos', $id, 'Técnico excluído');
        $this->flashSuccess('Técnico excluído.');
        $this->redirect('tecnicos');
    }
}
