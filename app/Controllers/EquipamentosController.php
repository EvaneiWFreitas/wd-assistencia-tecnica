<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Upload;

class EquipamentosController extends Controller
{
    public function index(): void
    {
        $clienteId = (int) ($_GET['cliente_id'] ?? 0);
        $q = trim($_GET['q'] ?? '');

        $sql = 'SELECT 
    e.id,
    e.cliente_id,
    e.codigo, 
    e.modelo,
    c.nome AS cliente_nome, 
    cat.nome AS categoria_nome, 
    e.tipo_equipamento, 
    m.nome AS marca_nome, 
    e.numero_serie, 
    e.polegadas
    FROM equipamentos e
    JOIN clientes c ON c.id = e.cliente_id
    LEFT JOIN categorias_equipamentos cat ON cat.id = e.categoria_id
    LEFT JOIN marcas m ON m.id = e.marca_id
    WHERE 1=1';
        $params = [];
        if ($clienteId > 0) {
            $sql .= ' AND e.cliente_id = ?';
            $params[] = $clienteId;
        }
        if ($q !== '') {
            $like = "%{$q}%";
            $sql .= ' AND (e.codigo LIKE ? OR e.modelo LIKE ? OR e.numero_serie LIKE ? OR c.nome LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        $sql .= ' ORDER BY e.id DESC';
        $equipamentos = Database::select($sql, $params);

        if (($_GET['json'] ?? '') === '1') {
            $this->json(['equipamentos' => $equipamentos]);
            return;
        }

        $this->view('equipamentos/index', [
            'pageTitle' => 'Equipamentos',
            'equipamentos' => $equipamentos,
            'q' => $q,
            'clienteId' => $clienteId,
        ]);
    }

    public function create(): void
    {
        $this->view('equipamentos/form', [
            'pageTitle' => 'Novo Equipamento',
            'equipamento' => null,
            'clientes' => Database::select('SELECT id, codigo, nome FROM clientes WHERE status=1 ORDER BY nome'),
            'categorias' => Database::select('SELECT * FROM categorias_equipamentos ORDER BY nome'),
            'marcas' => Database::select('SELECT * FROM marcas ORDER BY nome'),
            'fotos' => [],
            'nextCodigo' => $this->nextCodigo(),
            'clienteSelecionado' => (int) ($_GET['cliente_id'] ?? 0),
            'errors' => $this->errors(),
            'old' => $this->oldData(),
        ]);
    }

    public function edit($id): void
    {
        $equipamento = Database::first('SELECT * FROM equipamentos WHERE id = ?', [$id]);
        if (!$equipamento) {
            $this->flashError('Equipamento não encontrado.');
            $this->redirect('equipamentos');
        }
        $this->view('equipamentos/form', [
            'pageTitle' => 'Editar Equipamento',
            'equipamento' => $equipamento,
            'clientes' => Database::select('SELECT id, codigo, nome FROM clientes WHERE status=1 ORDER BY nome'),
            'categorias' => Database::select('SELECT * FROM categorias_equipamentos ORDER BY nome'),
            'marcas' => Database::select('SELECT * FROM marcas ORDER BY nome'),
            'fotos' => Database::select('SELECT * FROM equipamento_fotos WHERE equipamento_id = ?', [$id]),
            'nextCodigo' => $equipamento['codigo'],
            'clienteSelecionado' => (int) $equipamento['cliente_id'],
            'errors' => $this->errors(),
            'old' => [],
        ]);
    }

    public function show($id): void
    {
        $equipamento = Database::first(
            'SELECT e.*, c.nome AS cliente_nome, c.id AS cliente_id, cat.nome AS categoria_nome, m.nome AS marca_nome
             FROM equipamentos e JOIN clientes c ON c.id = e.cliente_id
             LEFT JOIN categorias_equipamentos cat ON cat.id = e.categoria_id
             LEFT JOIN marcas m ON m.id = e.marca_id
             WHERE e.id = ?',
            [$id]
        );
        if (!$equipamento) {
            $this->flashError('Equipamento não encontrado.');
            $this->redirect('equipamentos');
        }
        $fotos = Database::select('SELECT * FROM equipamento_fotos WHERE equipamento_id = ? ORDER BY id', [$id]);
        $ordens = Database::select('SELECT * FROM ordens_servico WHERE equipamento_id = ? ORDER BY id DESC', [$id]);
        $this->view('equipamentos/show', [
            'pageTitle' => 'Equipamento ' . $equipamento['codigo'],
            'equipamento' => $equipamento,
            'fotos' => $fotos,
            'ordens' => $ordens,
        ]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);

        $marcaNome = trim($_POST['marca'] ?? '');
        $marcaId = (int) ($_POST['marca_id'] ?? 0);
        if ($marcaNome !== '') {
            $exist = Database::first('SELECT id FROM marcas WHERE nome = ?', [$marcaNome]);
            $marcaId = $exist ? (int) $exist['id'] : Database::insert('INSERT INTO marcas (nome) VALUES (?)', [$marcaNome]);
        }

        $data = [
            'cliente_id' => (int) ($_POST['cliente_id'] ?? 0),
            'categoria_id' => (int) ($_POST['categoria_id'] ?? 0) ?: null,
            'marca_id' => $marcaId ?: null,
            'tipo_equipamento' => trim($_POST['tipo_equipamento'] ?? ''),
            'fabricante' => trim($_POST['fabricante'] ?? ''),
            'modelo' => trim($_POST['modelo'] ?? ''),
            'numero_serie' => trim($_POST['numero_serie'] ?? ''),
            'polegadas' => $_POST['polegadas'] !== '' ? (float) str_replace(',', '.', $_POST['polegadas']) : null,
            'tensao_alimentacao' => trim($_POST['tensao_alimentacao'] ?? ''),
            'estado_fisico' => trim($_POST['estado_fisico'] ?? ''),
            'acessorios_recebidos' => trim($_POST['acessorios_recebidos'] ?? ''),
            'controle_remoto' => isset($_POST['controle_remoto']) ? 1 : 0,
            'cabo_alimentacao' => isset($_POST['cabo_alimentacao']) ? 1 : 0,
            'base_suporte' => isset($_POST['base_suporte']) ? 1 : 0,
            'tela_trincada' => isset($_POST['tela_trincada']) ? 1 : 0,
            'observacoes_tecnicas' => trim($_POST['observacoes_tecnicas'] ?? ''),
        ];
        $codigo = trim($_POST['codigo'] ?? '');

        $errors = [];
        if (!$data['cliente_id']) $errors[] = 'Selecione o cliente proprietário.';
        if ($data['tipo_equipamento'] === '') $errors[] = 'Informe o tipo de equipamento.';
        if ($errors) {
            $this->withErrors($errors, $_POST);
            $this->redirect($id ? 'equipamentos/editar/' . $id : 'equipamentos/cadastro?cliente_id=' . $data['cliente_id']);
        }

        if ($id) {
            $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
            $params = array_values($data);
            $params[] = $id;
            Database::execute("UPDATE equipamentos SET {$sets}, atualizado_em = NOW() WHERE id = ?", $params);
            Audit::log('editar', 'equipamentos', $id, 'Equipamento atualizado');
        } else {
            $codigo = $codigo ?: $this->nextCodigo();
            $cols = array_merge(['codigo', 'status'], array_keys($data));
            $values = array_merge([$codigo, 1], array_values($data));
            $placeholders = implode(', ', array_fill(0, count($cols), '?'));
            $id = Database::insert('INSERT INTO equipamentos (' . implode(', ', $cols) . ') VALUES (' . $placeholders . ')', $values);
            Audit::log('criar', 'equipamentos', $id, 'Equipamento criado: ' . $codigo);
        }

        // Upload de fotos
        if (!empty($_FILES['fotos']['name'][0])) {
            $count = count($_FILES['fotos']['name']);
            for ($i = 0; $i < $count; $i++) {
                $file = [
                    'name' => $_FILES['fotos']['name'][$i],
                    'type' => $_FILES['fotos']['type'][$i],
                    'tmp_name' => $_FILES['fotos']['tmp_name'][$i],
                    'error' => $_FILES['fotos']['error'][$i],
                    'size' => $_FILES['fotos']['size'][$i],
                ];
                try {
                    $path = Upload::store($file, 'equipamentos');
                    if ($path) {
                        Database::execute('INSERT INTO equipamento_fotos (equipamento_id, caminho) VALUES (?, ?)', [$id, $path]);
                    }
                } catch (\Throwable $e) {
                    $this->flashWarning('Alguma foto não pôde ser enviada: ' . $e->getMessage());
                }
            }
        }

        $this->flashSuccess('Equipamento salvo com sucesso.');
        $this->redirect('equipamentos/ver/' . $id);
    }

    public function removeFoto($id): void
    {
        $this->verifyCsrf();
        $foto = Database::first('SELECT * FROM equipamento_fotos WHERE id = ?', [(int) $id]);
        if (!$foto) {
            $this->flashError('Foto não encontrada.');
            $this->redirect('equipamentos');
        }
        Upload::delete($foto['caminho']);
        Database::execute('DELETE FROM equipamento_fotos WHERE id = ?', [(int) $id]);
        Audit::log('equipamento_foto_excluir', 'equipamentos', (int) $foto['equipamento_id'], 'Foto removida');
        $this->flashSuccess('Foto removida.');
        $this->redirect('equipamentos/editar/' . (int) $foto['equipamento_id']);
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $os = (int) Database::value('SELECT COUNT(*) FROM ordens_servico WHERE equipamento_id = ?', [$id], 0);
        if ($os > 0) {
            $this->flashError('Não é possível excluir: equipamento possui ordens de serviço vinculadas.');
            $this->redirect('equipamentos');
        }
        foreach (Database::select('SELECT caminho FROM equipamento_fotos WHERE equipamento_id = ?', [$id]) as $f) {
            Upload::delete($f['caminho']);
        }
        Database::execute('DELETE FROM equipamentos WHERE id = ?', [$id]);
        Audit::log('excluir', 'equipamentos', $id, 'Equipamento excluído');
        $this->flashSuccess('Equipamento excluído.');
        $this->redirect('equipamentos');
    }

    private function nextCodigo(): string
    {
        $max = (int) Database::value('SELECT COALESCE(MAX(id),0) FROM equipamentos', [], 0);
        return 'EQP' . str_pad((string) ($max + 1), 5, '0', STR_PAD_LEFT);
    }
}
