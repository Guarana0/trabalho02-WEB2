<?php require __DIR__ . '/../requires/header.php'; ?>

<div class="container">
    <h2 class="titulo">Filtrar por categoria</h2>

    <p class="titulo">
        <a class="botao botao-claro" href="index.php?acao=pacotes&amp;categoria=todos">Todos</a>
        <a class="botao botao-claro" href="index.php?acao=pacotes&amp;categoria=praia">Praia</a>
        <a class="botao botao-claro" href="index.php?acao=pacotes&amp;categoria=cidade">Cidade</a>
        <a class="botao botao-claro" href="index.php?acao=pacotes&amp;categoria=natureza">Natureza</a>
    </p>

    <h2 class="titulo">Pacotes de viagem</h2>

    <p class="titulo">
        Exibindo <strong><?= count($pacotes) ?></strong> pacote(s).
    </p>

    <div class="grid">
        <?php foreach ($pacotes as $pacote): ?>
            <div class="card">
                <img src="img/<?= htmlspecialchars($pacote->getImagem()) ?>" alt="<?= htmlspecialchars($pacote->getNome()) ?>">
                <h3><?= htmlspecialchars($pacote->getNome()) ?></h3>
                <p><?= htmlspecialchars($pacote->getDescricao()) ?></p>
                <p><strong>R$ <?= number_format($pacote->getValor(), 2, ',', '.') ?></strong></p>

                <?php if ($pacote->getQtdDisponivel() > 0): ?>
                    <p>Disponível</p>
                <?php else: ?>
                    <p>Esgotado</p>
                <?php endif; ?>

                <a class="botao" href="index.php?acao=detalhes&amp;id=<?= $pacote->getId() ?>">
                    Ver detalhes
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/../requires/footer.php'; ?>
