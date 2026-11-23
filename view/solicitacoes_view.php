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
                <p>Quantidade: <?= (int) ($solicitacao['quantidade'] ?? 1) ?></p>
                <p>Valor: R$ <?= number_format((float) $solicitacao['valor'], 2, ',', '.') ?></p>
                <?php if (!empty($solicitacao['data_reserva'])): ?>
                    <p>Data da reserva: <?= htmlspecialchars($solicitacao['data_reserva']) ?></p>
                <?php endif; ?>
                <?php if (!empty($solicitacao['observacoes'])): ?>
                    <p>Observações: <?= htmlspecialchars($solicitacao['observacoes']) ?></p>
                <?php endif; ?>

                <form method="post" action="index.php?acao=solicitacao_cancelar">
                    <input type="hidden" name="id" value="<?= (int) $solicitacao['id'] ?>">
                    <button class="botao" type="submit">Cancelar</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/../requires/footer.php'; ?>