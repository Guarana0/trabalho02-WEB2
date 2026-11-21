<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CEFETUR - Agência de Viagens</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<nav class="navbar">
    <div class="logo">CEFETUR</div>
    <div>
        <a href="index.php?acao=inicio">Início</a>
        <a href="index.php?acao=pacotes">Pacotes</a>
        <?php if (!empty($usuario_id)): ?>
            <?php if ($usuario_perfil === 'admin'): ?>
                <a href="index.php?acao=admin_pacotes">Gerenciar</a>
            <?php else: ?>
                <a href="index.php?acao=minhas_solicitacoes">Minhas solicitações</a>
            <?php endif; ?>
            <a href="index.php?acao=logout">Sair</a>
        <?php else: ?>
            <a href="index.php?acao=login">Entrar</a>
            <a href="index.php?acao=cadastro">Cadastrar</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <?php if (!empty($mensagem)): ?>
        <p class="alerta"><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <div class="carrossel">
        <div class="slides">
            <img class="slide ativo" src="img/Salvador_img.jpg" alt="Salvador">
            <img class="slide" src="img/Rio_img.jpg" alt="Rio de Janeiro">
            <img class="slide" src="img/Amazonas_img.jpg" alt="Amazonas">
            <img class="slide" src="img/Gramado_img.jpg" alt="Gramado">
        </div>
        <button class="carrossel-anterior" type="button" onclick="mudarSlide(-1)">‹</button>
        <button class="carrossel-proximo" type="button" onclick="mudarSlide(1)">›</button>
    </div>

    <div class="introducao">
        <div><img src="img/PessoasFazendoTurismo.jpeg" alt="Pessoas fazendo turismo"></div>
        <div>
            <h1>Transforme sua viagem com a nossa agência</h1>
            <p>Somos uma agência de viagens criada para transformar sonhos em experiências inesquecíveis, oferecendo destinos incríveis, preços acessíveis e atendimento de qualidade.</p>
        </div>
    </div>

    <h2 class="titulo">Por que escolher a CEFETUR?</h2>
    <div class="grid">
        <div class="card titulo"><h3>100% Seguro</h3><p>Viagens protegidas com atendimento profissional.</p></div>
        <div class="card titulo"><h3>Melhor Preço</h3><p>Pacotes com ótimo custo-benefício.</p></div>
        <div class="card titulo"><h3>Atendimento</h3><p>Equipe pronta para ajudar você.</p></div>
    </div>

    <h2 class="titulo">Pacotes disponíveis</h2>
    <div class="grid">
        <?php foreach ($pacotes as $pacote): ?>
            <?php if ($pacote->getQtdDisponivel() > 0): ?>
                <div class="card">
                    <img src="img/<?= htmlspecialchars($pacote->getImagem()) ?>" alt="<?= htmlspecialchars($pacote->getNome()) ?>">
                    <h3><?= htmlspecialchars($pacote->getNome()) ?></h3>
                    <p><?= htmlspecialchars($pacote->getDescricao()) ?></p>
                    <p><strong>R$ <?= number_format($pacote->getValor(), 2, ',', '.') ?></strong></p>
                    <a class="botao" href="index.php?acao=detalhes&amp;id=<?= $pacote->getId() ?>">Ver detalhes</a>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
<script>
let slideAtual = 0;
let slides = document.querySelectorAll('.slide');

function mostrarSlide(posicao) {
    for (let i = 0; i < slides.length; i++) {
        slides[i].classList.remove('ativo');
    }

    slideAtual = posicao;

    if (slideAtual >= slides.length) {
        slideAtual = 0;
    }

    if (slideAtual < 0) {
        slideAtual = slides.length - 1;
    }

    slides[slideAtual].classList.add('ativo');
}

function mudarSlide(valor) {
    mostrarSlide(slideAtual + valor);
}

setInterval(function () {
    mudarSlide(1);
}, 2000);
</script>
</body>
</html>
