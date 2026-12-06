<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class BackupController extends Controller
{
    private string $dir;

    public function __construct()
    {
        $this->dir = STORAGE_PATH . '/backups';
        if (!is_dir($this->dir)) {
            @mkdir($this->dir, 0775, true);
        }
    }

    public function index(): void
    {
        $arquivos = [];
        if (is_dir($this->dir)) {
            foreach (glob($this->dir . '/*.sql') ?: [] as $file) {
                $arquivos[] = [
                    'nome' => basename($file),
                    'tamanho' => filesize($file),
                    'data' => date('Y-m-d H:i:s', filemtime($file)),
                ];
            }
            usort($arquivos, fn($a, $b) => strcmp($b['data'], $a['data']));
        }
        $this->view('backup/index', [
            'pageTitle' => 'Backup do Banco de Dados',
            'arquivos' => $arquivos,
        ]);
    }

    public function criar(): void
    {
        $this->verifyCsrf();
        $cfg = config('database');
        $dump = config('backup.mysqldump');
        if (!is_file($dump)) {
            $dump = 'mysqldump';
        }
        $nome = 'backup_' . date('Ymd_His') . '.sql';
        $arquivo = $this->dir . DIRECTORY_SEPARATOR . $nome;
        $cmd = escapeshellarg($dump)
            . ' --host=' . escapeshellarg($cfg['host'])
            . ' --port=' . (int) $cfg['port']
            . ' --user=' . escapeshellarg($cfg['username']);
        if (!empty($cfg['password'])) {
            $cmd .= ' --password=' . escapeshellarg($cfg['password']);
        }
        $cmd .= ' --single-transaction --routines --add-drop-table ' . escapeshellarg($cfg['database'])
            . ' > ' . escapeshellarg($arquivo) . ' 2>&1';

        exec($cmd, $output, $code);
        if ($code !== 0 || !is_file($arquivo) || filesize($arquivo) === 0) {
            @unlink($arquivo);
            $this->flashError('Falha ao gerar backup. Verifique o caminho do mysqldump. ' . implode(' ', (array) $output));
            $this->redirect('backup');
        }
        Database::execute('INSERT INTO backups (nome_arquivo, tamanho, usuario_id) VALUES (?,?,?)', [$nome, filesize($arquivo), $_SESSION['user_id'] ?? null]);
        Audit::log('backup_criar', 'backups', null, 'Backup criado: ' . $nome);
        $this->flashSuccess('Backup gerado: ' . $nome);
        $this->redirect('backup');
    }

    public function download($file): void
    {
        $file = basename((string) $file);
        $path = $this->dir . DIRECTORY_SEPARATOR . $file;
        if (!is_file($path) || !str_ends_with($file, '.sql')) {
            $this->flashError('Arquivo não encontrado.');
            $this->redirect('backup');
        }
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public function restaurar(): void
    {
        $this->verifyCsrf();
        $file = basename((string) ($_POST['arquivo'] ?? ''));
        $path = $this->dir . DIRECTORY_SEPARATOR . $file;
        if (!is_file($path) || !str_ends_with($file, '.sql')) {
            $this->flashError('Arquivo de backup inválido.');
            $this->redirect('backup');
        }
        $cfg = config('database');
        $mysql = config('backup.mysql');
        if (!is_file($mysql)) {
            $mysql = 'mysql';
        }
        $cmd = escapeshellarg($mysql)
            . ' --host=' . escapeshellarg($cfg['host'])
            . ' --port=' . (int) $cfg['port']
            . ' --user=' . escapeshellarg($cfg['username']);
        if (!empty($cfg['password'])) {
            $cmd .= ' --password=' . escapeshellarg($cfg['password']);
        }
        $cmd .= ' ' . escapeshellarg($cfg['database']) . ' < ' . escapeshellarg($path) . ' 2>&1';

        exec($cmd, $output, $code);
        Audit::log('backup_restaurar', 'backups', null, 'Restauração do arquivo: ' . $file);
        if ($code !== 0) {
            $this->flashError('Falha ao restaurar. ' . implode(' ', (array) $output));
        } else {
            $this->flashSuccess('Backup restaurado com sucesso.');
        }
        $this->redirect('backup');
    }

    public function excluir($file): void
    {
        $this->verifyCsrf();
        $file = basename((string) $file);
        $path = $this->dir . DIRECTORY_SEPARATOR . $file;
        if (!is_file($path) || !str_ends_with($file, '.sql')) {
            $this->flashError('Arquivo não encontrado.');
            $this->redirect('backup');
        }
        @unlink($path);
        Database::execute('DELETE FROM backups WHERE nome_arquivo = ?', [$file]);
        Audit::log('backup_excluir', 'backups', null, 'Backup excluído: ' . $file);
        $this->flashSuccess('Backup excluído.');
        $this->redirect('backup');
    }
}
