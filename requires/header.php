<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agência de Turismo - Cefetur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/estilo.css">
    <style>
      .degrade-navbar { background: linear-gradient(90deg, #67a8fd, #0e0242); }
      .navbar-dark .navbar-nav .nav-link { color: #fff; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark degrade-navbar py-2 shadow">
  <div class="container-fluid px-5">
    <a class="navbar-brand d-flex align-items-center fw-bold" href="index.php?acao=inicio">
      <img src="img/cefet.png" alt="Cefetur" width="90" height="90" class="me-3">
      <span style="font-size: 32px; letter-spacing: 1px; color: #f8f9fa;">CEFETUR</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fs-5">
        <li class="nav-item"><a class="nav-link active" href="index.php?acao=inicio">Início</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?acao=pacotes">Pacotes</a></li>
        <?php if (!empty($usuario_id)): ?>
          <?php if ($usuario_perfil === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="index.php?acao=admin_pacotes">Gerenciar</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="index.php?acao=minhas_solicitacoes">Solicitações</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="index.php?acao=logout">Sair</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="index.php?acao=login">Entrar</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?acao=cadastro">Cadastrar</a></li>
        <?php endif; ?>
      </ul>
      <a href="index.php?acao=pacotes" class="btn btn-light ms-lg-3 fw-semibold px-4 py-2">Reservar agora</a>
      <button id="botao-tema" type="button" class="btn btn-light ms-lg-2 px-3" aria-label="Alternar tema">
        <svg class="icone-tema" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
      </button>
    </div>
  </div>
</nav>
