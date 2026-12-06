<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class FornecedoresController extends Controller
{
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $sql = 'SELECT f.*, (SELECT COUNT(*) FROM pecas p WHERE p.fornecedor_id = f.id) AS total_pecas FROM fornecedores f WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $like = "%{$q}%";
            $sql .= ' AND (f.nome LIKE ? OR f.cpf_cnpj LIKE ? OR f.telefone LIKE ?)';
            array_push($params, $like, $like, $like);
        }
        $sql .= ' ORDER BY f.nome';
        $this->view('fornecedores/index', [
            'pageTitle' => 'Fornecedores',
            'fornecedores' => Database::select($sql, $params),
            'q' => $q,
        ]);
    }

    public function create(): void
    {
        $this->view('fornecedores/form', ['pageTitle' => 'Novo Fornecedor', 'fornecedor' => null, 'errors' => $this->errors()]);
    }

    public function edit($id): void
    {
        $fornecedor = Database::first('SELECT * FROM fornecedores WHERE id = ?', [$id]);
        if (!$fornecedor) { $this->flashError('Fornecedor não encontrado.'); $this->redirect('fornecedores'); }
        $this->view('fornecedores/form', ['pageTitle' => 'Editar Fornecedor', 'fornecedor' => $fornecedor, 'errors' => $this->errors()]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'nome' => trim($_POST['nome'] ?? ''),
            'tipo' => ($_POST['tipo'] ?? 'PJ') === 'PF' ? 'PF' : 'PJ',
            'cpf_cnpj' => trim($_POST['cpf_cnpj'] ?? ''),
            'telefone' => trim($_POST['telefone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'cep' => trim($_POST['cep'] ?? ''),
            'endereco' => trim($_POST['endereco'] ?? ''),
            'numero' => trim($_POST['numero'] ?? ''),
            'complemento' => trim($_POST['complemento'] ?? ''),
            'bairro' => trim($_POST['bairro'] ?? ''),
            'cidade' => trim($_POST['cidade'] ?? ''),
            'estado' => trim($_POST['estado'] ?? ''),
            'contato' => trim($_POST['contato'] ?? ''),
            'produtos_fornecidos' => trim($_POST['produtos_fornecidos'] ?? ''),
            'observacoes' => trim($_POST['observacoes'] ?? ''),
        ];
        $errors = [];
        if ($data['nome'] === '') $errors[] = 'Informe o nome/razão social.';
        if ($errors) {
            $this->withErrors($errors, $_POST);
            $this->redirect($id ? 'fornecedores/editar/' . $id : 'fornecedores/cadastro');
        }
        if ($id) {
            $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
            $params = array_values($data);
            $params[] = $id;
            Database::execute("UPDATE fornecedores SET {$sets} WHERE id = ?", $params);
            Audit::log('editar', 'fornecedores', $id, 'Fornecedor atualizado: ' . $data['nome']);
            $this->flashSuccess('Fornecedor atualizado.');
        } else {
            $cols = array_merge(['status'], array_keys($data));
            $values = array_merge([1], array_values($data));
            $newId = Database::insert('INSERT INTO fornecedores (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', $values);
            Audit::log('criar', 'fornecedores', $newId, 'Fornecedor criado: ' . $data['nome']);
            $this->flashSuccess('Fornecedor cadastrado.');
        }
        $this->redirect('fornecedores');
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $vinculos = (int) Database::value('SELECT COUNT(*) FROM pecas WHERE fornecedor_id = ?', [$id], 0);
        if ($vinculos > 0) {
            $this->flashError('Não é possível excluir: existem peças vinculadas.');
            $this->redirect('fornecedores');
        }
        Database::execute('DELETE FROM fornecedores WHERE id = ?', [$id]);
        Audit::log('excluir', 'fornecedores', $id, 'Fornecedor excluído');
        $this->flashSuccess('Fornecedor excluído.');
        $this->redirect('fornecedores');
    }
}
