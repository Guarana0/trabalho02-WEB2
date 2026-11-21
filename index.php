<?php

session_start();

function carregarClasse($classe)
{
    $pastas = ['model', 'controller'];

    foreach ($pastas as $pasta) {
        $arquivo = __DIR__ . '/' . $pasta . '/' . $classe . '.php';

        if (file_exists($arquivo)) {
            require $arquivo;
            return;
        }
    }
}

spl_autoload_register('carregarClasse');

require __DIR__ . '/config/conexao.php';

$acao = $_GET['acao'] ?? 'inicio';

$rotas = [
    'inicio' => ['PacoteController', 'inicio'],
    'pacotes' => ['PacoteController', 'listar'],
    'detalhes' => ['PacoteController', 'detalhes'],
    'cadastro' => ['UsuarioController', 'cadastro'],
    'login' => ['UsuarioController', 'login'],
    'logout' => ['UsuarioController', 'logout'],
    'admin_pacotes' => ['PacoteController', 'adminListar'],
    'admin_pacote_criar' => ['PacoteController', 'adminCriar'],
    'admin_pacote_editar' => ['PacoteController', 'adminEditar'],
    'admin_pacote_excluir' => ['PacoteController', 'adminExcluir'],
    'solicitacao_criar' => ['SolicitacaoController', 'criar'],
    'minhas_solicitacoes' => ['SolicitacaoController', 'listar'],
    'solicitacao_cancelar' => ['SolicitacaoController', 'cancelar']
];

if (!isset($rotas[$acao])) {
    http_response_code(404);
    require __DIR__ . '/view/erro404_view.php';
    exit;
}

$classe = $rotas[$acao][0];
$metodo = $rotas[$acao][1];
$controlador = new $classe();
$controlador->$metodo();
