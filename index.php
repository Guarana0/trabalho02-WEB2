<?php

require_once __DIR__ . '/controller/Controller.php';
require_once __DIR__ . '/controller/PacoteController.php';

$controller = $_GET['controller'] ?? 'pacote';
$action = $_GET['action'] ?? 'index';

$rotas = [
    'pacote' => [
        'index' => 'index',
        'mostrar' => 'mostrar'
    ]
];

if (!isset($rotas[$controller][$action])) {
    http_response_code(404);
    exit('Página não encontrada.');
}

$pacoteController = new PacoteController();

if ($action === 'mostrar') {
    $pacoteController->$action($_GET['id'] ?? null);
} else {
    $pacoteController->$action();
}
