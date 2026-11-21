<?php

class UsuarioController extends Controller
{
    public function cadastro()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('cadastro', []);
            return;
        }

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($nome === '' || $email === '' || strlen($senha) < 6) {
            $this->render('cadastro', ['erro' => 'Preencha os dados corretamente. A senha precisa ter 6 caracteres.']);
            return;
        }

        $model = $this->model('UsuarioModel');
        if ($model->emailExiste($email)) {
            $this->render('cadastro', ['erro' => 'Este e-mail já está cadastrado.']);
            return;
        }

        if ($model->cadastrar($nome, $email, $senha)) {
            $this->mensagem('Cadastro realizado. Faça login.');
            $this->redirecionar('login');
        }

        $this->render('cadastro', ['erro' => 'Não foi possível cadastrar.']);
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('login', []);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $usuario = $this->model('UsuarioModel')->autenticar($email, $senha);

        if (!$usuario) {
            $this->render('login', ['erro' => 'E-mail ou senha inválidos.']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        if ((int) $usuario['ehadmin'] === 1) {
            $_SESSION['usuario_perfil'] = 'admin';
        } else {
            $_SESSION['usuario_perfil'] = 'cliente';
        }

        $this->mensagem('Login realizado com sucesso.');
        $this->redirecionar('inicio');
    }

    public function logout()
    {
        $this->exigirLogin();
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?acao=inicio');
        exit;
    }
}