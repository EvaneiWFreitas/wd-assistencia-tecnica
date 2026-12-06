<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Upload;

class ClientesController extends Controller
{
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $sql = "SELECT c.*,
                    (SELECT COUNT(*) FROM equipamentos e WHERE e.cliente_id = c.id) AS total_equipamentos,
                    (SELECT COUNT(*) FROM ordens_servico o WHERE o.cliente_id = c.id) AS total_os
                FROM clientes c WHERE 1=1";
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (c.nome LIKE ? OR c.cpf_cnpj LIKE ? OR c.telefone LIKE ? OR c.codigo LIKE ? OR c.email LIKE ?)';
            $like = "%{$q}%";
            $params = [$like, $like, $like, $like, $like];
        }
        $sql .= ' ORDER BY c.nome';
        $clientes = Database::select($sql, $params);

        $this->view('clientes/index', ['pageTitle' => 'Clientes', 'clientes' => $clientes, 'q' => $q]);
    }

    public function create(): void
    {
        $this->view('clientes/form', [
            'pageTitle' => 'Novo Cliente',
            'cliente' => null,
            'nextCodigo' => $this->nextCodigo(),
            'errors' => $this->errors(),
            'old' => $this->oldData(),
        ]);
    }

    public function edit($id): void
    {
        $cliente = Database::first('SELECT * FROM clientes WHERE id = ?', [$id]);
        if (!$cliente) {
            $this->flashError('Cliente não encontrado.');
            $this->redirect('clientes');
        }
        $this->view('clientes/form', [
            'pageTitle' => 'Editar Cliente',
            'cliente' => $cliente,
            'nextCodigo' => $cliente['codigo'],
            'errors' => $this->errors(),
            'old' => [],
        ]);
    }

    public function show($id): void
    {
        $cliente = Database::first('SELECT * FROM clientes WHERE id = ?', [$id]);
        if (!$cliente) {
            $this->flashError('Cliente não encontrado.');
            $this->redirect('clientes');
        }
        $equipamentos = Database::select(
            'SELECT e.*, cat.nome AS categoria_nome FROM equipamentos e
             LEFT JOIN categorias_equipamentos cat ON cat.id = e.categoria_id
             WHERE e.cliente_id = ? ORDER BY e.id DESC',
            [$id]
        );
        $ordens = Database::select(
            'SELECT o.*, t.nome AS tecnico_nome FROM ordens_servico o
             LEFT JOIN tecnicos t ON t.id = o.tecnico_id
             WHERE o.cliente_id = ? ORDER BY o.id DESC',
            [$id]
        );
        $this->view('clientes/show', [
            'pageTitle' => 'Cliente: ' . $cliente['nome'],
            'cliente' => $cliente,
            'equipamentos' => $equipamentos,
            'ordens' => $ordens,
        ]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);

        $data = [
            'nome' => trim($_POST['nome'] ?? ''),
            'tipo' => ($_POST['tipo'] ?? 'PF') === 'PJ' ? 'PJ' : 'PF',
            'cpf_cnpj' => trim($_POST['cpf_cnpj'] ?? ''),
            'rg_ie' => trim($_POST['rg_ie'] ?? ''),
            'data_nascimento' => ($_POST['data_nascimento'] ?? '') ?: null,
            'telefone' => trim($_POST['telefone'] ?? ''),
            'whatsapp' => trim($_POST['whatsapp'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'cep' => trim($_POST['cep'] ?? ''),
            'endereco' => trim($_POST['endereco'] ?? ''),
            'numero' => trim($_POST['numero'] ?? ''),
            'complemento' => trim($_POST['complemento'] ?? ''),
            'bairro' => trim($_POST['bairro'] ?? ''),
            'cidade' => trim($_POST['cidade'] ?? ''),
            'estado' => trim($_POST['estado'] ?? ''),
            'observacoes' => trim($_POST['observacoes'] ?? ''),
        ];
        $codigo = trim($_POST['codigo'] ?? '');

        // Upload de foto do cliente
        if (!empty($_FILES['foto']['name'][0])) {
            $count = count($_FILES['foto']['name']);
            for ($i = 0; $i < $count; $i++) {
                $file = [
                    'name' => $_FILES['foto']['name'][$i],
                    'type' => $_FILES['foto']['type'][$i],
                    'tmp_name' => $_FILES['foto']['tmp_name'][$i],
                    'error' => $_FILES['foto']['error'][$i],
                    'size' => $_FILES['foto']['size'][$i],
                ];
try {
                    $path = Upload::store($file, 'clientes');
                    if ($path) {
                        // Se já existir foto anterior, exclui
                        $exist = $id ? Database::first('SELECT foto FROM clientes WHERE id = ?', [$id]) : null;
                        if ($exist && $exist['foto']) {
                            Upload::delete($exist['foto']);
                        }
                        // Para edição, associa a este cliente; para novo, será inserido depois
                        $data['foto'] = $path;
                    }
                } catch (\Throwable $e) {
                    $this->flashWarning('A foto "' . $file['name'] . '" não pôde ser enviada: ' . $e->getMessage());
                }
            }
        }

        $errors = [];
        if ($data['nome'] === '') $errors[] = 'Informe o nome/razão social.';
        if ($data['cpf_cnpj'] === '') $errors[] = 'Informe o CPF/CNPJ.';
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';

        if (!$errors && $data['cpf_cnpj'] !== '') {
            $dup = Database::first('SELECT id FROM clientes WHERE cpf_cnpj = ? AND id <> ?', [$data['cpf_cnpj'], $id]);
            if ($dup) $errors[] = 'Já existe um cliente com este CPF/CNPJ.';
        }

        if ($errors) {
            $this->withErrors($errors, $_POST);
            $this->redirect($id ? 'clientes/editar/' . $id : 'clientes/cadastro');
        }

        if ($id) {
            $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
            $params = array_values($data);
            $params[] = $id;
            Database::execute("UPDATE clientes SET {$sets}, atualizado_em = NOW() WHERE id = ?", $params);
            Audit::log('editar', 'clientes', $id, 'Cliente atualizado: ' . $data['nome']);
            $this->flashSuccess('Cliente atualizado com sucesso.');
        } else {
            $codigo = $codigo ?: $this->nextCodigo();
            $cols = array_merge(['codigo', 'status'], array_keys($data));
            $values = array_merge([$codigo, 1], array_values($data));
            $placeholders = implode(', ', array_fill(0, count($cols), '?'));
            $newId = Database::insert(
                'INSERT INTO clientes (' . implode(', ', $cols) . ') VALUES (' . $placeholders . ')',
                $values
            );
            Audit::log('criar', 'clientes', $newId, 'Cliente criado: ' . $data['nome']);
            $this->flashSuccess('Cliente cadastrado com sucesso.');
        }

        $this->redirect('clientes');
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $equip = (int) Database::value('SELECT COUNT(*) FROM equipamentos WHERE cliente_id = ?', [$id], 0);
        $os = (int) Database::value('SELECT COUNT(*) FROM ordens_servico WHERE cliente_id = ?', [$id], 0);
        if ($equip > 0 || $os > 0) {
            $this->flashError('Não é possível excluir: cliente possui equipamentos ou ordens de serviço vinculadas.');
            $this->redirect('clientes');
        }
        Database::execute('DELETE FROM clientes WHERE id = ?', [$id]);
        Audit::log('excluir', 'clientes', $id, 'Cliente excluído');
        $this->flashSuccess('Cliente excluído.');
        $this->redirect('clientes');
    }

    public function buscar(): void
    {
        $q = trim($_GET['q'] ?? '');
        $rows = Database::select(
            'SELECT id, codigo, nome, cpf_cnpj, telefone FROM clientes WHERE nome LIKE ? OR cpf_cnpj LIKE ? OR codigo LIKE ? ORDER BY nome LIMIT 20',
            ["%{$q}%", "%{$q}%", "%{$q}%"]
        );
        $this->json(['clientes' => $rows]);
    }

    private function nextCodigo(): string
    {
        $max = (int) Database::value('SELECT COALESCE(MAX(id),0) FROM clientes', [], 0);
        return 'CLI' . str_pad((string) ($max + 1), 5, '0', STR_PAD_LEFT);
    }
}
