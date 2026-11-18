<?php

class Controller {
    public function Model($model) {
        require '../model/' . $model . '.php';
        $classe = '../model/' .  $model;
        return new $classe();
    }

    public function view($view) {
        require '../view' . $view . '.php';
    }

    public function paginaNaoEncontrada() {
        $this->view('erro404');
    }
}