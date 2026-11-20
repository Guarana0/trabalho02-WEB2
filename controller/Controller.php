<?php

require __DIR__ . '/../config/conexao.php';

// esse arquivo é so para a configiuração do controller 
class Controller {
    public function Model($model) {
        global $pdo;

        // carerega o model
        require __DIR__ . '/../model/' . $model . '.php';
        $classe = $model;
        return new $classe($pdo);
    }

    public function view($view, $data = []) {
        extract($data);
        require __DIR__ . '/../view/' . $view . '.php';
    }

    public function paginaNaoEncontrada() {
        $this->view('erro404');
        
    }
}