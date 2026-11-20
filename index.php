<?php

session_start();

require_once __DIR__ . '/controller/Controller.php';
require_once __DIR__ . '/controller/PacoteController.php';
require_once __DIR__ . '/controller/UsuarioController.php';

$controller = $_GET['controller'] ?? 'pacote';
$action = $_GET['action'] ?? 'index';

$rotas = [
    'pacote' => [
        'index' => 'index',
        'mostrar' => 'mostrar',
        'criar' => 'criar',
        'editar' => 'editar',
        'deletar' => 'deletar'
    ],
    'usuario' => [
        'login' => 'login',
        'logout' => 'logout'
    ]
];

if (!isset($rotas[$controller][$action])) {
    http_response_code(404);
    exit('Página não encontrada.');
}

if ($controller === 'pacote') {
    $instancia = new PacoteController();

    if (in_array($action, ['mostrar', 'editar', 'deletar'], true)) {
        $instancia->$action($_GET['id'] ?? null);
    } else {
        $instancia->$action();
    }
} elseif ($controller === 'usuario') {
    $instancia = new UsuarioController();
    $instancia->$action();
}
