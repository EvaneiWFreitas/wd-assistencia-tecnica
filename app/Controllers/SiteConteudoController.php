<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Upload;

class SiteConteudoController extends Controller
{
    public function index(): void
    {
        $keys = [
            'empresa_nome','empresa_telefone','empresa_whatsapp','empresa_email',
            'empresa_endereco','empresa_numero','empresa_bairro','empresa_cidade','empresa_estado','empresa_cep',
            'empresa_horario','empresa_cnpj','empresa_logo',
            'site_favicon','site_logo_menu','site_hero_images',
            'site_hero_titulo','site_hero_destaque','site_hero_subtitulo','site_hero_badge',
            'site_brand_subtitulo',
            'site_menu_1_label','site_menu_1_href',
            'site_menu_2_label','site_menu_2_href',
            'site_menu_3_label','site_menu_3_href',
            'site_menu_4_label','site_menu_4_href',
            'site_menu_cta1_label','site_menu_cta1_href',
            'site_menu_cta2_label','site_menu_cta2_href',
        ];
        $config = [];
        foreach ($keys as $k) {
            $config[$k] = setting($k, '');
        }
        $heroImages = [];
        if (!empty($config['site_hero_images'])) {
            $decoded = json_decode((string) $config['site_hero_images'], true);
            if (is_array($decoded)) $heroImages = array_values(array_filter($decoded));
        }

        $this->view('site_conteudo/index', [
            'pageTitle' => 'ConteÃºdo do Site',
            'config' => $config,
            'heroImages' => $heroImages,
        ]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $campos = $_POST['config'] ?? [];
        if (!is_array($campos)) {
            $this->flashError('Dados invÃ¡lidos.');
            $this->redirect('site-conteudo');
        }
        $permitidos = [
            'empresa_nome','empresa_telefone','empresa_whatsapp','empresa_email',
            'empresa_endereco','empresa_numero','empresa_bairro','empresa_cidade','empresa_estado','empresa_cep',
            'empresa_horario','empresa_cnpj',
            'site_hero_titulo','site_hero_destaque','site_hero_subtitulo','site_hero_badge',
            'site_brand_subtitulo',
            'site_menu_1_label','site_menu_1_href',
            'site_menu_2_label','site_menu_2_href',
            'site_menu_3_label','site_menu_3_href',
            'site_menu_4_label','site_menu_4_href',
            'site_menu_cta1_label','site_menu_cta1_href',
            'site_menu_cta2_label','site_menu_cta2_href',
        ];
        foreach ($campos as $chave => $valor) {
            $chave = preg_replace('/[^a-z0-9_]/i', '', (string) $chave);
            if ($chave === '' || !in_array($chave, $permitidos, true)) continue;
            $valor = is_array($valor) ? implode(',', $valor) : trim((string) $valor);
            $this->upsertConfig($chave, $valor, str_starts_with($chave, 'site_') ? 'site' : 'empresa');
        }
        Audit::log('editar', 'configuracoes', null, 'ConteÃºdo do site atualizado');
        $this->flashSuccess('InformaÃ§Ãµes do site salvas.');
        $this->redirect('site-conteudo');
    }

    public function uploadHero(): void
    {
        $this->verifyCsrf();
        $images = $this->getHeroImages();
        $files = $this->normalizeFiles($_FILES['hero_images'] ?? null);
        $uploaded = 0;
        foreach ($files as $file) {
            if (empty($file['name'])) continue;
            try {
                $path = Upload::store($file, 'site/hero', 5242880);
                if ($path) {
                    $images[] = $path;
                    $uploaded++;
                }
            } catch (\Throwable $e) {
                $this->flashWarning('Imagem "' . ($file['name'] ?? '') . '" nÃ£o enviada: ' . $e->getMessage());
            }
        }
        $this->upsertConfig('site_hero_images', json_encode(array_values($images), JSON_UNESCAPED_SLASHES), 'site');
        if ($uploaded > 0) {
            Audit::log('upload', 'configuracoes', null, 'Imagens de fundo do site atualizadas');
            $this->flashSuccess($uploaded . ' imagem(ns) de fundo adicionada(s).');
        } else {
            $this->flashError('Nenhuma imagem vÃ¡lida foi enviada.');
        }
        $this->redirect('site-conteudo');
    }

    public function removeHero(): void
    {
        $this->verifyCsrf();
        $img = (string) ($_POST['imagem'] ?? '');
        $images = $this->getHeroImages();
        $new = [];
        $removed = false;
        foreach ($images as $path) {
            if ($path === $img && !$removed) {
                Upload::delete($path);
                $removed = true;
                continue;
            }
            $new[] = $path;
        }
        $this->upsertConfig('site_hero_images', json_encode(array_values($new), JSON_UNESCAPED_SLASHES), 'site');
        Audit::log('excluir', 'configuracoes', null, 'Imagem de fundo removida');
        $this->flashSuccess('Imagem de fundo removida.');
        $this->redirect('site-conteudo');
    }

    public function uploadIcon(): void
    {
        $this->verifyCsrf();
        $type = $_POST['tipo'] ?? 'favicon';
        $map = [
            'favicon' => ['key' => 'site_favicon', 'dir' => 'site/icons', 'label' => 'Ãcone do navegador'],
            'logo_menu' => ['key' => 'site_logo_menu', 'dir' => 'site/icons', 'label' => 'Logo do menu superior'],
        ];
        if (!isset($map[$type])) {
            $this->flashError('Tipo de Ã­cone invÃ¡lido.');
            $this->redirect('site-conteudo');
        }
        try {
                        $allowed = Upload::IMAGE_TYPES;
            if ($type === 'favicon') {
                $allowed['image/x-icon'] = 'ico';
                $allowed['image/x-ico'] = 'ico';
                $allowed['image/vnd.microsoft.icon'] = 'ico';
                $allowed['image/svg+xml'] = 'svg';
                $allowed['image/svg'] = 'svg';
            }
            $path = Upload::store($_FILES['icone'] ?? [], $map[$type]['dir'], 2097152, $allowed);
            if (!$path) {
                $this->flashError('Selecione uma imagem.');
                $this->redirect('site-conteudo');
            }
            $old = setting($map[$type]['key'], '');
            $this->upsertConfig($map[$type]['key'], $path, 'site');
            if ($old) Upload::delete($old);
            Audit::log('upload', 'configuracoes', null, $map[$type]['label'] . ' atualizado');
            $this->flashSuccess($map[$type]['label'] . ' atualizado.');
        } catch (\Throwable $e) {
            $this->flashError('Erro no upload: ' . $e->getMessage());
        }
        $this->redirect('site-conteudo');
    }

    public function removeIcon(): void
    {
        $this->verifyCsrf();
        $type = $_POST['tipo'] ?? '';
        $map = [
            'favicon' => 'site_favicon',
            'logo_menu' => 'site_logo_menu',
        ];
        if (!isset($map[$type])) {
            $this->flashError('Tipo invÃ¡lido.');
            $this->redirect('site-conteudo');
        }
        $old = setting($map[$type], '');
        if ($old) Upload::delete($old);
        $this->upsertConfig($map[$type], '', 'site');
        Audit::log('excluir', 'configuracoes', null, 'Ãcone removido: ' . $type);
        $this->flashSuccess('Ãcone removido.');
        $this->redirect('site-conteudo');
    }

    private function getHeroImages(): array
    {
        $raw = setting('site_hero_images', '');
        $decoded = json_decode((string) $raw, true);
        return is_array($decoded) ? array_values(array_filter($decoded)) : [];
    }

    private function upsertConfig(string $chave, string $valor, string $grupo = 'site'): void
    {
        $existe = Database::first('SELECT id FROM configuracoes WHERE chave = ?', [$chave]);
        if ($existe) {
            Database::execute('UPDATE configuracoes SET valor = ? WHERE chave = ?', [$valor, $chave]);
        } else {
            Database::execute('INSERT INTO configuracoes (chave, valor, grupo) VALUES (?,?,?)', [$chave, $valor, $grupo]);
        }
    }

    private function normalizeFiles($files): array
    {
        if (!$files || empty($files['name'])) return [];
        if (is_array($files['name'])) {
            $out = [];
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                $out[] = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i] ?? '',
                    'tmp_name' => $files['tmp_name'][$i] ?? '',
                    'error' => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                    'size' => $files['size'][$i] ?? 0,
                ];
            }
            return $out;
        }
        return [$files];
    }
}

