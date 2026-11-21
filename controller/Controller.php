<?php

abstract class Controller
{
    protected function model(string $nome)
    {
        global $pdo;
        $classe = $nome;
        return new $classe($pdo);
    }

    protected function render(string $view, array $dados = [])
    {
        $dados['usuario_id'] = $_SESSION['usuario_id'] ?? null;
        $dados['usuario_nome'] = $_SESSION['usuario_nome'] ?? null;
        $dados['usuario_perfil'] = $_SESSION['usuario_perfil'] ?? null;
        $dados['mensagem'] = $_SESSION['mensagem'] ?? '';
        $dados['erro'] = $dados['erro'] ?? ($_SESSION['erro'] ?? '');
        unset($_SESSION['mensagem'], $_SESSION['erro']);
        extract($dados);
        require __DIR__ . '/../view/' . $view . '_view.php';
    }

    protected function redirecionar(string $acao)
    {
        header('Location: index.php?acao=' . $acao);
        exit;
    }

    protected function exigirLogin()
    {
        if (!isset($_SESSION['usuario_id'])) {
            $_SESSION['erro'] = 'Faça login para continuar.';
            $this->redirecionar('login');
        }
    }

    protected function exigirPerfil(string $perfil)
    {
        $this->exigirLogin();
        if (($_SESSION['usuario_perfil'] ?? '') !== $perfil) {
            http_response_code(403);
            $this->render('acesso_negado', []);
            exit;
        }
    }

    protected function mensagem(string $texto)
    {
        $_SESSION['mensagem'] = $texto;
    }

    protected function paginaNaoEncontrada()
    {
        http_response_code(404);
        $this->render('erro404', []);
        exit;
    }
}