<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class SiteController extends Controller
{
    public function home(): void
    {
        $empresa = [
            'nome'      => setting('empresa_nome', 'W&D Assistência Técnica'),
            'telefone'  => setting('empresa_telefone', ''),
            'whatsapp'  => setting('empresa_whatsapp', setting('empresa_telefone', '')),
            'email'     => setting('empresa_email', 'prwilliannascimento@hotmail.com'),
            'endereco'  => trim(implode(', ', array_filter([
                setting('empresa_endereco', 'Rua Dardo'),
                setting('empresa_numero', ''),
                setting('empresa_bairro', 'Vilar dos Teles'),
            ]))),
            'cidade'    => setting('empresa_cidade', 'São João de Meriti'),
            'estado'    => setting('empresa_estado', 'RJ'),
            'cep'       => setting('empresa_cep', ''),
            'horario'   => setting('empresa_horario', 'Seg à Sex: 08h às 18h | Sáb: 08h às 12h'),
            'logo'      => setting('empresa_logo', ''),
            'favicon'   => setting('site_favicon', ''),
            'logo_menu' => setting('site_logo_menu', ''),
            'hero_badge'    => setting('site_hero_badge', 'Atendimento ágil, transparente e com garantia'),
            'hero_titulo'   => setting('site_hero_titulo', 'Seu equipamento em boas mãos,'),
            'hero_destaque' => setting('site_hero_destaque', 'do diagnóstico à entrega.'),
            'hero_subtitulo'=> setting('site_hero_subtitulo', 'Assistência técnica especializada em eletrônicos com laudo claro, orçamento sem surpresa e acompanhamento online do seu reparo em cada etapa.'),
        ];

        // Garante que labels/hrefs de menu tenham valores padrão (caso o banco esteja vazio)
        if (!isset($empresa['menu_1_label']) || $empresa['menu_1_label']==='') {
            $empresa['menu_1_label'] = 'Serviços'; $empresa['menu_1_href']  = 'servicos';
        }
        if (!isset($empresa['menu_2_label']) || $empresa['menu_2_label']==='') {
            $empresa['menu_2_label'] = 'Como funciona'; $empresa['menu_2_href']  = 'como-funciona';
        }
        if (!isset($empresa['menu_3_label']) || $empresa['menu_3_label']==='') {
            $empresa['menu_3_label'] = 'Acompanhar OS'; $empresa['menu_3_href']  = 'acompanhar';
        }
        if (!isset($empresa['menu_4_label']) || $empresa['menu_4_label']==='') {
            $empresa['menu_4_label'] = 'Contato'; $empresa['menu_4_href']  = 'contato';
        }
        if (!isset($empresa['menu_cta1_label']) || $empresa['menu_cta1_label']==='') {
            $empresa['menu_cta1_label'] = 'Área do cliente'; $empresa['menu_cta1_href']  = 'login';
        }
        if (!isset($empresa['menu_cta2_label']) || $empresa['menu_cta2_label']==='') {
            $empresa['menu_cta2_label'] = 'Solicitar Orçamento'; $empresa['menu_cta2_href']  = '#solicitar';
        }

        $heroImages = [];
        $rawHero = setting('site_hero_images', '');
        $decoded = json_decode((string) $rawHero, true);
        if (is_array($decoded)) {
            $heroImages = array_values(array_filter($decoded));
        }

        try {
            $categorias = Database::select('SELECT id, nome FROM categorias_equipamentos ORDER BY nome');
            $marcas = Database::select('SELECT id, nome FROM marcas ORDER BY nome');
        } catch (\Throwable $e) {
            $categorias = [];
            $marcas = [];
        }

        $this->view('site/home', [
            'pageTitle' => $empresa['nome'] . ' - Assistência Técnica Especializada',
            'empresa' => $empresa,
            'categorias' => $categorias,
            'marcas' => $marcas,
            'heroImages' => $heroImages,
            'errors' => $this->errors(),
            'old' => $_SESSION['_old'] ?? [],
            'sucesso' => $_SESSION['site_sucesso'] ?? null,
        ], 'site');
        unset($_SESSION['_old'], $_SESSION['site_sucesso']);
    }

    public function solicitar(): void
    {
        $this->verifyCsrf();

        $nome = trim((string) ($_POST['nome'] ?? ''));
        $telefone = trim((string) ($_POST['telefone'] ?? ''));
        $whatsapp = trim((string) ($_POST['whatsapp'] ?? $telefone));
        $email = trim((string) ($_POST['email'] ?? ''));
        $cpf = trim((string) ($_POST['cpf_cnpj'] ?? ''));
        $tipoPessoa = ($_POST['tipo'] ?? 'PF') === 'PJ' ? 'PJ' : 'PF';
        $cep = trim((string) ($_POST['cep'] ?? ''));
        $endereco = trim((string) ($_POST['endereco'] ?? ''));
        $numero = trim((string) ($_POST['numero'] ?? ''));
        $bairro = trim((string) ($_POST['bairro'] ?? ''));
        $cidade = trim((string) ($_POST['cidade'] ?? ''));
        $estado = trim((string) ($_POST['estado'] ?? ''));

        $categoriaId = (int) ($_POST['categoria_id'] ?? 0) ?: null;
        $marcaId = (int) ($_POST['marca_id'] ?? 0) ?: null;
        $tipoEquip = trim((string) ($_POST['tipo_equipamento'] ?? ''));
        $modelo = trim((string) ($_POST['modelo'] ?? ''));
        $serie = trim((string) ($_POST['numero_serie'] ?? ''));
        $acessorios = trim((string) ($_POST['acessorios_recebidos'] ?? ''));
        $defeito = trim((string) ($_POST['defeito_informado'] ?? ''));

        $errors = [];
        if ($nome === '') $errors[] = 'Informe seu nome completo.';
        if ($telefone === '' && $whatsapp === '') $errors[] = 'Informe um telefone ou WhatsApp para contato.';
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';
        if ($tipoEquip === '' && !$categoriaId) $errors[] = 'Informe o tipo do equipamento.';
        if ($defeito === '') $errors[] = 'Descreva o problema apresentado pelo equipamento.';
        if ($cpf !== '') {
            $digits = only_digits($cpf);
            if ($tipoPessoa === 'PF' && strlen($digits) !== 11) $errors[] = 'CPF inválido.';
            if ($tipoPessoa === 'PJ' && strlen($digits) !== 14) $errors[] = 'CNPJ inválido.';
        }

        if ($errors) {
            $this->withErrors($errors, $_POST);
            $this->redirect('');
        }

        $osNumero = null;
        $protocolo = null;

        Database::transaction(function () use (
            &$osNumero, &$protocolo,
            $nome, $telefone, $whatsapp, $email, $cpf, $tipoPessoa, $cep, $endereco, $numero, $bairro, $cidade, $estado,
            $categoriaId, $marcaId, $tipoEquip, $modelo, $serie, $acessorios, $defeito
        ) {
            $cliente = null;
            $cpfDigits = only_digits($cpf);
            if ($cpfDigits !== '') {
                $cliente = Database::first("SELECT * FROM clientes WHERE REPLACE(REPLACE(REPLACE(REPLACE(cpf_cnpj,'.',''),'-',''),'/',''),' ','') = ? LIMIT 1", [$cpfDigits]);
            }
            if (!$cliente && $email !== '') {
                $cliente = Database::first('SELECT * FROM clientes WHERE LOWER(email) = LOWER(?) LIMIT 1', [$email]);
            }

            if ($cliente) {
                $clienteId = (int) $cliente['id'];
                Database::execute('UPDATE clientes SET nome=?, telefone=?, whatsapp=?, email=?, cep=?, endereco=?, numero=?, bairro=?, cidade=?, estado=?, atualizado_em=NOW() WHERE id=?', [
                    $nome,
                    $telefone ?: $cliente['telefone'],
                    $whatsapp ?: $cliente['whatsapp'],
                    $email ?: $cliente['email'],
                    $cep ?: $cliente['cep'],
                    $endereco ?: $cliente['endereco'],
                    $numero ?: $cliente['numero'],
                    $bairro ?: $cliente['bairro'],
                    $cidade ?: $cliente['cidade'],
                    $estado ?: $cliente['estado'],
                    $clienteId,
                ]);
            } else {
                $max = (int) Database::value('SELECT COALESCE(MAX(id),0) FROM clientes', [], 0);
                $codigo = 'CLI' . str_pad((string) ($max + 1), 5, '0', STR_PAD_LEFT);
                $clienteId = Database::insert(
                    'INSERT INTO clientes (codigo, nome, tipo, cpf_cnpj, telefone, whatsapp, email, cep, endereco, numero, bairro, cidade, estado, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,1)',
                    [$codigo, $nome, $tipoPessoa, $cpf, $telefone, $whatsapp, $email, $cep, $endereco, $numero, $bairro, $cidade, $estado]
                );
            }

            $tipoEquipFinal = $tipoEquip;
            if ($tipoEquipFinal === '' && $categoriaId) {
                $cat = Database::first('SELECT nome FROM categorias_equipamentos WHERE id = ?', [$categoriaId]);
                $tipoEquipFinal = $cat['nome'] ?? 'Equipamento';
            }
            $maxEq = (int) Database::value('SELECT COALESCE(MAX(id),0) FROM equipamentos', [], 0);
            $equipCodigo = 'EQP' . str_pad((string) ($maxEq + 1), 5, '0', STR_PAD_LEFT);
            $equipId = Database::insert(
                'INSERT INTO equipamentos (codigo, cliente_id, categoria_id, marca_id, tipo_equipamento, modelo, numero_serie, acessorios_recebidos, status) VALUES (?,?,?,?,?,?,?,?,1)',
                [$equipCodigo, $clienteId, $categoriaId, $marcaId, $tipoEquipFinal, $modelo, $serie, $acessorios]
            );

            $prefixo = setting('os_prefixo', 'OS');
            $seq = (int) setting('os_proximo_numero', 1);
            $osNumero = $prefixo . str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
            Database::execute('UPDATE configuracoes SET valor = ? WHERE chave = ?', [(string) ($seq + 1), 'os_proximo_numero']);

            $osId = Database::insert(
                'INSERT INTO ordens_servico (numero, cliente_id, equipamento_id, defeito_informado, prioridade, status, garantia_dias, acessorios_recebidos, observacoes, data_abertura)
                 VALUES (?,?,?,?,?,?,?,?,?,NOW())',
                [
                    $osNumero,
                    $clienteId,
                    $equipId,
                    $defeito,
                    'normal',
                    'aberta',
                    (int) setting('garantia_dias_padrao', 90),
                    $acessorios,
                    'Solicitação registrada pelo site.',
                ]
            );

            Database::execute(
                'INSERT INTO historico_os (os_id, status_anterior, status_novo, usuario_id, observacao) VALUES (?,?,?,?,?)',
                [$osId, null, 'aberta', null, 'Solicitação aberta pelo cliente via site']
            );

            $protocolo = $osNumero;
            Audit::log('criar', 'ordens_servico', $osId, 'Solicitação via site: ' . $osNumero);
        });

        $_SESSION['site_sucesso'] = [
            'protocolo' => $protocolo,
            'nome' => $nome,
        ];
$this->redirect('?enviado=1#solicitar');
    }

    public function servicos(): void
    {
        [$empresa, $heroImages, $categorias, $marcas] = $this->baseData();
        $this->view("site/servicos", [
            "pageTitle" => "Serviços - " . $empresa["nome"],
            "empresa" => $empresa,
            "categorias" => $categorias,
            "marcas" => $marcas,
            "heroImages" => $heroImages,
            "errors" => $this->errors(),
            "old" => $_SESSION["_old"] ?? [],
            "sucesso" => $_SESSION["site_sucesso"] ?? null,
        ], "site");
    }

    public function comoFunciona(): void
    {
        [$empresa, $heroImages, $categorias, $marcas] = $this->baseData();
        $this->view("site/como-funciona", [
            "pageTitle" => "Como funciona - " . $empresa["nome"],
            "empresa" => $empresa,
            "categorias" => $categorias,
            "marcas" => $marcas,
            "heroImages" => $heroImages,
            "errors" => $this->errors(),
            "old" => $_SESSION["_old"] ?? [],
            "sucesso" => $_SESSION["site_sucesso"] ?? null,
        ], "site");
    }

    public function acompanhar(): void
    {
        [$empresa, $heroImages, $categorias, $marcas] = $this->baseData();
        $this->view("site/acompanhar", [
            "pageTitle" => "Acompanhar OS - " . $empresa["nome"],
            "empresa" => $empresa,
            "categorias" => $categorias,
            "marcas" => $marcas,
            "heroImages" => $heroImages,
            "errors" => $this->errors(),
            "old" => $_SESSION["_old"] ?? [],
            "sucesso" => $_SESSION["site_sucesso"] ?? null,
        ], "site");
    }

    public function contato(): void
    {
        [$empresa, $heroImages, $categorias, $marcas] = $this->baseData();
        $this->view("site/contato", [
            "pageTitle" => "Contato - " . $empresa["nome"],
            "empresa" => $empresa,
            "categorias" => $categorias,
            "marcas" => $marcas,
            "heroImages" => $heroImages,
            "errors" => $this->errors(),
            "old" => $_SESSION["_old"] ?? [],
            "sucesso" => $_SESSION["site_sucesso"] ?? null,
        ], "site");
        unset($_SESSION["_old"], $_SESSION["site_sucesso"]);
    }

    public function favicon(): void
    {
        $info = favicon_info();
        if ($info['fs_path'] !== '' && is_file($info['fs_path'])) {
            header('Content-Type: ' . $info['type']);
            header('Content-Length: ' . filesize($info['fs_path']));
            header('Cache-Control: public, max-age=86400');
            readfile($info['fs_path']);
            exit;
        }
        http_response_code(204);
        exit;
    }

    private function baseData(): array
    {
        $empresa = [
            "nome"      => setting("empresa_nome", "W&D Assistência Técnica"),
            "telefone"  => setting("empresa_telefone", ""),
            "whatsapp"  => setting("empresa_whatsapp", setting("empresa_telefone", "")),
            "email"     => setting("empresa_email", ""),
            "endereco"  => trim(implode(", ", array_filter([
                setting("empresa_endereco", ""),
                setting("empresa_numero", ""),
                setting("empresa_bairro", ""),
            ]))),
            "cidade"    => setting("empresa_cidade", ""),
            "estado"    => setting("empresa_estado", ""),
            "cep"       => setting("empresa_cep", ""),
            "horario"   => setting("empresa_horario", "Seg a Sex: 08h às 18h | Sáb: 08h às 12h"),
            "logo"      => setting("empresa_logo", ""),
            "favicon"   => setting("site_favicon", ""),
            "logo_menu" => setting("site_logo_menu", ""),
            "hero_badge"    => setting("site_hero_badge", "Atendimento ágil, transparente e com garantia"),
            "hero_titulo"   => setting("site_hero_titulo", "Seu equipamento em boas mãos,"),
            "hero_destaque" => setting("site_hero_destaque", "do diagnóstico à entrega."),
            "hero_subtitulo"=> setting("site_hero_subtitulo", "Assistência técnica especializada em eletrônicos com laudo claro, orçamento sem surpresa e acompanhamento online do seu reparo em cada etapa."),
        ];

        // Garante que labels/hrefs de menu tenham valores padrão (caso o banco esteja vazio)
        if (!isset($empresa["menu_1_label"]) || $empresa["menu_1_label"]==="") {
            $empresa["menu_1_label"] = "Serviços"; $empresa["menu_1_href"]  = "servicos";
        }
        if (!isset($empresa["menu_2_label"]) || $empresa["menu_2_label"]==="") {
            $empresa["menu_2_label"] = "Como funciona"; $empresa["menu_2_href"]  = "como-funciona";
        }
        if (!isset($empresa["menu_3_label"]) || $empresa["menu_3_label"]==="") {
            $empresa["menu_3_label"] = "Acompanhar OS"; $empresa["menu_3_href"]  = "acompanhar";
        }
        if (!isset($empresa["menu_4_label"]) || $empresa["menu_4_label"]==="") {
            $empresa["menu_4_label"] = "Contato"; $empresa["menu_4_href"]  = "contato";
        }
        if (!isset($empresa["menu_cta1_label"]) || $empresa["menu_cta1_label"]==="") {
            $empresa["menu_cta1_label"] = "Área do cliente"; $empresa["menu_cta1_href"]  = "login";
        }
        if (!isset($empresa["menu_cta2_label"]) || $empresa["menu_cta2_label"]==="") {
            $empresa["menu_cta2_label"] = "Solicitar Orçamento"; $empresa["menu_cta2_href"]  = "#solicitar";
        }

        $heroImages = [];
        $rawHero = setting("site_hero_images", "");
        $decoded = json_decode((string) $rawHero, true);
        if (is_array($decoded)) {
            $heroImages = array_values(array_filter($decoded));
        }

        try {
            $categorias = Database::select("SELECT id, nome FROM categorias_equipamentos ORDER BY nome");
            $marcas = Database::select("SELECT id, nome FROM marcas ORDER BY nome");
        } catch (\Throwable $e) {
            $categorias = [];
            $marcas = [];
        }

        return [$empresa, $heroImages, $categorias, $marcas];
    }
}
