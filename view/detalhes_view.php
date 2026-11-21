<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= htmlspecialchars($pacote->getNome()) ?></title><link rel="stylesheet" href="css/estilo.css"></head>
<body>
<nav class="navbar"><div class="logo">CEFETUR</div><div><a href="index.php?acao=inicio">Início</a><a href="index.php?acao=pacotes">Pacotes</a><?php if (!empty($usuario_id)): ?><a href="index.php?acao=logout">Sair</a><?php else: ?><a href="index.php?acao=login">Entrar</a><?php endif; ?></div></nav>
<div class="container">
    <?php if (!empty($mensagem)): ?><p class="alerta"><?= htmlspecialchars($mensagem) ?></p><?php endif; ?>
    <?php if (!empty($erro)): ?><p class="erro"><?= htmlspecialchars($erro) ?></p><?php endif; ?>
    <div class="detalhes">
        <img src="img/<?= htmlspecialchars($pacote->getImagem()) ?>" alt="<?= htmlspecialchars($pacote->getNome()) ?>">
        <div>
            <h1><?= htmlspecialchars($pacote->getNome()) ?></h1>
            <p><?= htmlspecialchars($pacote->getDescricao()) ?></p>
            <h2>R$ <?= number_format($pacote->getValor(), 2, ',', '.') ?></h2>
            <p>Disponíveis: <?= $pacote->getQtdDisponivel() ?></p>
            <p>Categorias: <?= htmlspecialchars(implode(', ', $pacote->getCategorias())) ?></p>
            <?php if (!empty($usuario_id) && $usuario_perfil === 'cliente' && $pacote->getQtdDisponivel() > 0): ?>
                <form class="formulario" method="post" action="index.php?acao=solicitacao_criar">
                    <input type="hidden" name="pacote_id" value="<?= $pacote->getId() ?>">
                    <label>Quantidade</label>
                    <input type="number" name="quantidade" min="1" max="<?= $pacote->getQtdDisponivel() ?>" required>
                    <label>Data de início</label>
                    <input type="date" name="data_inicio" required>
                    <label>Data de término</label>
                    <input type="date" name="data_fim" required>
                    <label>Observações</label>
                    <textarea name="observacoes" rows="3"></textarea>
                    <button class="botao botao-verde" type="submit">Solicitar pacote</button>
                </form>
            <?php elseif (empty($usuario_id)): ?>
                <a class="botao" href="index.php?acao=login">Entre para solicitar</a>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
