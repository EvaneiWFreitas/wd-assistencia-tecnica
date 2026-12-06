<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\License;

class LicencaController extends Controller
{
    public function index(): void
    {
        $lic = License::current();
        $historico = [];
        try {
            $historico = \App\Core\Database::select('SELECT * FROM licencas ORDER BY id DESC LIMIT 30');
        } catch (\Throwable $e) {
        }
        $this->view('licenca/index', [
            'pageTitle' => 'Licença',
            'licenca' => $lic,
            'diasRestantes' => License::daysRemaining(),
            'ativa' => License::isActive(),
            'historico' => $historico,
        ]);
    }

    public function ativar(): void
    {
        $this->verifyCsrf();
        $tipo = $_POST['tipo'] ?? 'mensal';
        $tipos = ['demo', 'mensal', 'trimestral', 'semestral', 'anual', 'vitalicia'];
        if (!in_array($tipo, $tipos, true)) {
            $this->flashError('Tipo de licença inválido.');
            $this->redirect('licenca');
        }
        $inicio = $_POST['data_inicio'] ?: date('Y-m-d');
        $vencimento = $_POST['data_vencimento'] ?: null;
        License::activate($tipo, $inicio, $vencimento, trim($_POST['chave'] ?? '') ?: null);
        $this->flashSuccess('Licença ativada.');
        $this->redirect('licenca');
    }

    public function renovar(): void
    {
        $this->verifyCsrf();
        $dias = (int) ($_POST['dias'] ?? 30);
        if ($dias <= 0) $dias = 30;
        if (!License::current()) {
            License::activate('personalizada', date('Y-m-d'), date('Y-m-d', strtotime("+{$dias} days")));
        } else {
            License::extend($dias);
        }
        $this->flashSuccess("Licença renovada por {$dias} dias.");
        $this->redirect('licenca');
    }

    public function bloquear(): void
    {
        $this->verifyCsrf();
        $acao = $_POST['acao'] ?? 'bloquear';
        if ($acao === 'desbloquear') {
            License::unblock();
            $this->flashSuccess('Licença desbloqueada.');
        } else {
            License::block();
            $this->flashSuccess('Licença bloqueada.');
        }
        $this->redirect('licenca');
    }
}
