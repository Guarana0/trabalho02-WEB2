<?php require __DIR__ . '/../requires/header.php'; ?>

<div class="container">
    <h1>Minhas solicitações</h1>

    <?php if (!empty($mensagem)): ?>
        <p class="alerta"><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <div class="grid">
        <?php foreach ($solicitacoes as $solicitacao): ?>
            <div class="card">
                <h3><?= htmlspecialchars($solicitacao['nome']) ?></h3>
                <p>Quantidade: <?= $solicitacao['quantidade'] ?></p>
                <p>Início: <?= htmlspecialchars($solicitacao['data_inicio']) ?></p>
                <p>Término: <?= htmlspecialchars($solicitacao['data_fim']) ?></p>
                <p>Status: <?= htmlspecialchars($solicitacao['status']) ?></p>

                <?php if ($solicitacao['status'] === 'ativa'): ?>
                    <form method="post" action="index.php?acao=solicitacao_cancelar">
                        <input type="hidden" name="id" value="<?= $solicitacao['id'] ?>">
                        <button class="botao" type="submit">Cancelar</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/../requires/footer.php'; ?>
