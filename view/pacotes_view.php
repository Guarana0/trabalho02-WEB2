<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pacotes - CEFETUR</title><link rel="stylesheet" href="css/estilo.css"></head>
<body>
<nav class="navbar"><div class="logo">CEFETUR</div><div><a href="index.php?acao=inicio">Início</a><a href="index.php?acao=pacotes">Pacotes</a><?php if (!empty($usuario_id)): ?><a href="index.php?acao=logout">Sair</a><?php else: ?><a href="index.php?acao=login">Entrar</a><?php endif; ?></div></nav>
<div class="container">
    <h2 class="titulo">Filtrar por categoria</h2>
    <p class="titulo"><a class="botao botao-claro" href="index.php?acao=pacotes&amp;categoria=todos">Todos</a> <a class="botao botao-claro" href="index.php?acao=pacotes&amp;categoria=praia">Praia</a> <a class="botao botao-claro" href="index.php?acao=pacotes&amp;categoria=cidade">Cidade</a> <a class="botao botao-claro" href="index.php?acao=pacotes&amp;categoria=natureza">Natureza</a></p>
    <h2 class="titulo">Pacotes de viagem</h2>
    <p class="titulo">Exibindo <strong><?= count($pacotes) ?></strong> pacote(s).</p>
    <div class="grid">
        <?php foreach ($pacotes as $pacote): ?>
            <div class="card">
                <img src="img/<?= htmlspecialchars($pacote->getImagem()) ?>" alt="<?= htmlspecialchars($pacote->getNome()) ?>">
                <h3><?= htmlspecialchars($pacote->getNome()) ?></h3>
                <p><?= htmlspecialchars($pacote->getDescricao()) ?></p>
                <p><strong>R$ <?= number_format($pacote->getValor(), 2, ',', '.') ?></strong></p>
                <p><?= $pacote->getQtdDisponivel() > 0 ? 'Disponível' : 'Esgotado' ?></p>
                <a class="botao" href="index.php?acao=detalhes&amp;id=<?= $pacote->getId() ?>">Ver detalhes</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
