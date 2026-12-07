<?php
/*
 * Tabela de rotas do sistema.
 * Formato: [MÃ‰TODO, PADRÃƒO, 'Controlador@acao', [middlewares]]
 */

use App\Core\License;

$auth = ['auth'];

return [
    // Site pÃºblico (landing page)
    ['GET',  '/',           'SiteController@home', []],
    ['GET',  '/site',       'SiteController@home', []],
    ['GET',  '/favicon.ico','SiteController@favicon', []],
    ['POST', '/solicitar', 'SiteController@solicitar', []],
    ['GET',  '/servicos',      'SiteController@servicos', []],
    ['GET',  '/como-funciona', 'SiteController@comoFunciona', []],
    ['GET',  '/acompanhar',    'SiteController@acompanhar', []],
    ['GET',  '/contato',       'SiteController@contato', []],

    // AutenticaÃ§Ã£o
    ['GET',  '/login',  'AuthController@showLogin', ['guest']],
    ['POST', '/login',  'AuthController@login', ['guest']],
    ['GET',  '/logout', 'AuthController@logout', ['auth']],

    // Consulta pÃºblica de OS
    ['GET',  '/consulta',      'ConsultaController@index', []],
    ['POST', '/consulta',      'ConsultaController@buscar', []],
    ['GET',  '/consulta/{codigo}', 'ConsultaController@index', []],

    // SolicitaÃ§Ãµes recebidas pelo site
    ['GET',  '/solicitacoes',  'SolicitacoesController@index', ['auth', 'license', 'permission:os.acessar']],
    ['POST', '/solicitacoes/excluir/{id}', 'SolicitacoesController@destroy', ['auth', 'license', 'permission:os.gerenciar']],

    // ConteÃºdo do site pÃºblico
    ['GET',  '/site-conteudo',                 'SiteConteudoController@index', ['auth', 'license', 'permission:configuracoes.acessar']],
    ['POST', '/site-conteudo/salvar',          'SiteConteudoController@save', ['auth', 'license', 'permission:configuracoes.gerenciar']],
    ['POST', '/site-conteudo/hero/upload',     'SiteConteudoController@uploadHero', ['auth', 'license', 'permission:configuracoes.gerenciar']],
    ['POST', '/site-conteudo/hero/remover',    'SiteConteudoController@removeHero', ['auth', 'license', 'permission:configuracoes.gerenciar']],
    ['POST', '/site-conteudo/icone',           'SiteConteudoController@uploadIcon', ['auth', 'license', 'permission:configuracoes.gerenciar']],
    ['POST', '/site-conteudo/icone/remover',   'SiteConteudoController@removeIcon', ['auth', 'license', 'permission:configuracoes.gerenciar']],

    // Dashboard
    ['GET',  '/dashboard', 'DashboardController@index', ['auth', 'license']],
    ['GET',  '/dashboard/dados', 'DashboardController@dados', ['auth', 'license']],

    // Clientes
    ['GET',  '/clientes',               'ClientesController@index', ['auth', 'license', 'permission:clientes.acessar']],
    ['GET',  '/clientes/cadastro',      'ClientesController@create', ['auth', 'license', 'permission:clientes.gerenciar']],
    ['GET',  '/clientes/editar/{id}',   'ClientesController@edit', ['auth', 'license', 'permission:clientes.gerenciar']],
    ['GET',  '/clientes/ver/{id}',      'ClientesController@show', ['auth', 'license', 'permission:clientes.acessar']],
    ['POST', '/clientes/salvar',        'ClientesController@save', ['auth', 'license', 'permission:clientes.gerenciar']],
    ['POST', '/clientes/excluir/{id}',  'ClientesController@destroy', ['auth', 'license', 'permission:clientes.gerenciar']],
    ['GET',  '/clientes/buscar',        'ClientesController@buscar', ['auth', 'license', 'permission:clientes.acessar']],

    // Equipamentos
    ['GET',  '/equipamentos',              'EquipamentosController@index', ['auth', 'license', 'permission:equipamentos.acessar']],
    ['GET',  '/equipamentos/cadastro',     'EquipamentosController@create', ['auth', 'license', 'permission:equipamentos.gerenciar']],
    ['GET',  '/equipamentos/editar/{id}',  'EquipamentosController@edit', ['auth', 'license', 'permission:equipamentos.gerenciar']],
    ['GET',  '/equipamentos/ver/{id}',     'EquipamentosController@show', ['auth', 'license', 'permission:equipamentos.acessar']],
    ['POST', '/equipamentos/salvar',       'EquipamentosController@save', ['auth', 'license', 'permission:equipamentos.gerenciar']],
    ['POST', '/equipamentos/excluir/{id}', 'EquipamentosController@destroy', ['auth', 'license', 'permission:equipamentos.gerenciar']],
    ['POST', '/equipamentos/foto/excluir/{id}', 'EquipamentosController@removeFoto', ['auth', 'license', 'permission:equipamentos.gerenciar']],

    ['GET',  '/marcas-modelos',                      'MarcasModelosController@index', ['auth', 'license', 'permission:marcas_modelos.acessar']],
    ['POST', '/marcas-modelos/marca/salvar',         'MarcasModelosController@saveMarca', ['auth', 'license', 'permission:marcas_modelos.gerenciar']],
    ['POST', '/marcas-modelos/marca/excluir/{id}',   'MarcasModelosController@destroyMarca', ['auth', 'license', 'permission:marcas_modelos.gerenciar']],
    ['POST', '/marcas-modelos/modelo/salvar',        'MarcasModelosController@saveModelo', ['auth', 'license', 'permission:marcas_modelos.gerenciar']],
    ['POST', '/marcas-modelos/modelo/excluir/{id}',  'MarcasModelosController@destroyModelo', ['auth', 'license', 'permission:marcas_modelos.gerenciar']],

    // Defeitos
    ['GET',  '/defeitos',               'DefeitosController@index', ['auth', 'license', 'permission:defeitos.acessar']],
    ['GET',  '/defeitos/ver/{id}',      'DefeitosController@show', ['auth', 'license', 'permission:defeitos.acessar']],
    ['GET',  '/defeitos/cadastro',      'DefeitosController@create', ['auth', 'license', 'permission:defeitos.gerenciar']],
    ['GET',  '/defeitos/editar/{id}',   'DefeitosController@edit', ['auth', 'license', 'permission:defeitos.gerenciar']],
    ['POST', '/defeitos/salvar',        'DefeitosController@save', ['auth', 'license', 'permission:defeitos.gerenciar']],
    ['POST', '/defeitos/excluir/{id}',  'DefeitosController@destroy', ['auth', 'license', 'permission:defeitos.gerenciar']],

    // Ordens de ServiÃ§o
    ['GET',  '/os',                    'OrdensServicoController@index', ['auth', 'license', 'permission:os.acessar']],
    ['GET',  '/os/cadastro',           'OrdensServicoController@create', ['auth', 'license', 'permission:os.gerenciar']],
    ['GET',  '/os/editar/{id}',        'OrdensServicoController@edit', ['auth', 'license', 'permission:os.gerenciar']],
    ['GET',  '/os/ver/{id}',           'OrdensServicoController@show', ['auth', 'license', 'permission:os.acessar']],
    ['POST', '/os/salvar',             'OrdensServicoController@save', ['auth', 'license', 'permission:os.gerenciar']],
    ['POST', '/os/status/{id}',        'OrdensServicoController@changeStatus', ['auth', 'license', 'permission:os.gerenciar']],
    ['POST', '/os/pecas/{id}',         'OrdensServicoController@addPeca', ['auth', 'license', 'permission:os.gerenciar']],
    ['POST', '/os/servicos/{id}',      'OrdensServicoController@addServico', ['auth', 'license', 'permission:os.gerenciar']],
    ['POST', '/os/item/remover/{id}',  'OrdensServicoController@removeItem', ['auth', 'license', 'permission:os.gerenciar']],
    ['GET',  '/os/imprimir/{id}',      'OrdensServicoController@print', ['auth', 'license', 'permission:os.acessar']],
    ['POST', '/os/excluir/{id}',       'OrdensServicoController@destroy', ['auth', 'license', 'permission:os.gerenciar']],

    // OrÃ§amentos
    ['GET',  '/orcamentos',              'OrcamentosController@index', ['auth', 'license', 'permission:orcamentos.acessar']],
    ['GET',  '/orcamentos/cadastro',     'OrcamentosController@create', ['auth', 'license', 'permission:orcamentos.gerenciar']],
    ['POST', '/orcamentos/salvar',       'OrcamentosController@save', ['auth', 'license', 'permission:orcamentos.gerenciar']],
    ['GET',  '/orcamentos/ver/{id}',     'OrcamentosController@show', ['auth', 'license', 'permission:orcamentos.acessar']],
    ['POST', '/orcamentos/status/{id}',  'OrcamentosController@changeStatus', ['auth', 'license', 'permission:orcamentos.gerenciar']],
    ['GET',  '/orcamentos/imprimir/{id}', 'OrcamentosController@print', ['auth', 'license', 'permission:orcamentos.acessar']],

    // PeÃ§as / Estoque
    ['GET',  '/pecas',                  'PecasController@index', ['auth', 'license', 'permission:estoque.acessar']],
    ['GET',  '/pecas/cadastro',         'PecasController@create', ['auth', 'license', 'permission:estoque.gerenciar']],
    ['GET',  '/pecas/editar/{id}',      'PecasController@edit', ['auth', 'license', 'permission:estoque.gerenciar']],
    ['POST', '/pecas/salvar',           'PecasController@save', ['auth', 'license', 'permission:estoque.gerenciar']],
    ['POST', '/pecas/excluir/{id}',     'PecasController@destroy', ['auth', 'license', 'permission:estoque.gerenciar']],
    ['GET',  '/pecas/movimentacoes',    'PecasController@movimentacoes', ['auth', 'license', 'permission:estoque.acessar']],
    ['POST', '/pecas/movimentar',       'PecasController@movimentar', ['auth', 'license', 'permission:estoque.gerenciar']],

    // Fornecedores
    ['GET',  '/fornecedores',               'FornecedoresController@index', ['auth', 'license', 'permission:fornecedores.acessar']],
    ['GET',  '/fornecedores/cadastro',      'FornecedoresController@create', ['auth', 'license', 'permission:fornecedores.gerenciar']],
    ['GET',  '/fornecedores/editar/{id}',   'FornecedoresController@edit', ['auth', 'license', 'permission:fornecedores.gerenciar']],
    ['POST', '/fornecedores/salvar',        'FornecedoresController@save', ['auth', 'license', 'permission:fornecedores.gerenciar']],
    ['POST', '/fornecedores/excluir/{id}',  'FornecedoresController@destroy', ['auth', 'license', 'permission:fornecedores.gerenciar']],

    // TÃ©cnicos
    ['GET',  '/tecnicos',               'TecnicosController@index', ['auth', 'license', 'permission:tecnicos.acessar']],
    ['GET',  '/tecnicos/cadastro',      'TecnicosController@create', ['auth', 'license', 'permission:tecnicos.gerenciar']],
    ['GET',  '/tecnicos/editar/{id}',   'TecnicosController@edit', ['auth', 'license', 'permission:tecnicos.gerenciar']],
    ['GET',  '/tecnicos/ver/{id}',      'TecnicosController@show', ['auth', 'license', 'permission:tecnicos.acessar']],
    ['POST', '/tecnicos/salvar',        'TecnicosController@save', ['auth', 'license', 'permission:tecnicos.gerenciar']],
    ['POST', '/tecnicos/excluir/{id}',  'TecnicosController@destroy', ['auth', 'license', 'permission:tecnicos.gerenciar']],

    // Garantias
    ['GET',  '/garantias',              'GarantiasController@index', ['auth', 'license', 'permission:garantias.acessar']],
    ['POST', '/garantias/status/{id}',  'GarantiasController@changeStatus', ['auth', 'license', 'permission:garantias.gerenciar']],
    ['POST', '/garantias/excluir/{id}', 'GarantiasController@destroy', ['auth', 'license', 'permission:garantias.gerenciar']],

    // Financeiro
    ['GET',  '/financeiro',                    'FinanceiroController@index', ['auth', 'license', 'permission:financeiro.acessar']],
    ['GET',  '/financeiro/contas-receber',     'FinanceiroController@contasReceber', ['auth', 'license', 'permission:financeiro.acessar']],
    ['GET',  '/financeiro/contas-pagar',       'FinanceiroController@contasPagar', ['auth', 'license', 'permission:financeiro.acessar']],
    ['POST', '/financeiro/contas-receber/salvar', 'FinanceiroController@salvarContaReceber', ['auth', 'license', 'permission:financeiro.gerenciar']],
    ['POST', '/financeiro/contas-pagar/salvar',   'FinanceiroController@salvarContaPagar', ['auth', 'license', 'permission:financeiro.gerenciar']],
    ['POST', '/financeiro/contas-receber/baixar/{id}', 'FinanceiroController@baixarReceber', ['auth', 'license', 'permission:financeiro.gerenciar']],
    ['POST', '/financeiro/contas-pagar/baixar/{id}',   'FinanceiroController@baixarPagar', ['auth', 'license', 'permission:financeiro.gerenciar']],
    ['GET',  '/financeiro/caixa',              'FinanceiroController@caixa', ['auth', 'license', 'permission:financeiro.acessar']],
    ['POST', '/financeiro/caixa/abrir',        'FinanceiroController@abrirCaixa', ['auth', 'license', 'permission:financeiro.gerenciar']],
    ['POST', '/financeiro/caixa/movimentar',   'FinanceiroController@movimentarCaixa', ['auth', 'license', 'permission:financeiro.gerenciar']],
    ['POST', '/financeiro/caixa/fechar',       'FinanceiroController@fecharCaixa', ['auth', 'license', 'permission:financeiro.gerenciar']],

    // RelatÃ³rios
    ['GET',  '/relatorios',            'RelatoriosController@index', ['auth', 'license', 'permission:relatorios.acessar']],
    ['GET',  '/relatorios/{tipo}',     'RelatoriosController@gerar', ['auth', 'license', 'permission:relatorios.acessar']],
    ['GET',  '/relatorios/{tipo}/exportar', 'RelatoriosController@exportar', ['auth', 'license', 'permission:relatorios.acessar']],

    // UsuÃ¡rios
    ['GET',  '/usuarios',               'UsuariosController@index', ['auth', 'license', 'permission:usuarios.acessar']],
    ['GET',  '/usuarios/cadastro',      'UsuariosController@create', ['auth', 'license', 'permission:usuarios.gerenciar']],
    ['GET',  '/usuarios/editar/{id}',   'UsuariosController@edit', ['auth', 'license', 'permission:usuarios.gerenciar']],
    ['GET',  '/usuarios/ver/{id}',      'UsuariosController@show', ['auth', 'license', 'permission:usuarios.acessar']],
    ['POST', '/usuarios/salvar',        'UsuariosController@save', ['auth', 'license', 'permission:usuarios.gerenciar']],
    ['POST', '/usuarios/excluir/{id}',  'UsuariosController@destroy', ['auth', 'license', 'permission:usuarios.gerenciar']],

    // ConfiguraÃ§Ãµes
    ['GET',  '/configuracoes',          'ConfiguracoesController@index', ['auth', 'license', 'permission:configuracoes.acessar']],
    ['POST', '/configuracoes/salvar',   'ConfiguracoesController@save', ['auth', 'license', 'permission:configuracoes.gerenciar']],
    ['POST', '/configuracoes/logo',     'ConfiguracoesController@uploadLogo', ['auth', 'license', 'permission:configuracoes.gerenciar']],

    // Licenciamento
    ['GET',  '/licenca',            'LicencaController@index', ['auth']],
    ['POST', '/licenca/ativar',     'LicencaController@ativar', ['auth', 'permission:licenca.gerenciar']],
    ['POST', '/licenca/renovar',    'LicencaController@renovar', ['auth', 'permission:licenca.gerenciar']],
    ['POST', '/licenca/bloquear',   'LicencaController@bloquear', ['auth', 'permission:licenca.gerenciar']],

    // Backup
    ['GET',  '/backup',             'BackupController@index', ['auth', 'license', 'permission:backup.acessar']],
    ['POST', '/backup/criar',       'BackupController@criar', ['auth', 'license', 'permission:backup.gerenciar']],
    ['GET',  '/backup/download/{file}', 'BackupController@download', ['auth', 'license', 'permission:backup.acessar']],
    ['POST', '/backup/restaurar',   'BackupController@restaurar', ['auth', 'license', 'permission:backup.gerenciar']],
    ['POST', '/backup/excluir/{file}', 'BackupController@excluir', ['auth', 'license', 'permission:backup.gerenciar']],

    // Auditoria (Master)
    ['GET',  '/auditoria',          'UsuariosController@auditoria', ['auth', 'license', 'permission:auditoria.acessar']],
];

