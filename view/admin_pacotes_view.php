<?php require __DIR__ . '/../requires/header.php'; ?>

<div class="container">
    <h1>Pacotes</h1>

    <?php if (!empty($mensagem)): ?>
        <p class="alerta"><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <p>
        <a class="botao" href="index.php?acao=admin_pacote_criar">
            Novo pacote
        </a>
    </p>

    <table class="tabela">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Valor</th>
            <th>Disponível</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($pacotes as $pacote): ?>
            <tr>
                <td><?= $pacote->getId() ?></td>
                <td><?= htmlspecialchars($pacote->getNome()) ?></td>
                <td>R$ <?= number_format($pacote->getValor(), 2, ',', '.') ?></td>
                <td><?= $pacote->getQtdDisponivel() ?></td>
                <td>
                    <a href="index.php?acao=admin_pacote_editar&amp;id=<?= $pacote->getId() ?>">
                        Editar
                    </a>

                    <form method="post" action="index.php?acao=admin_pacote_excluir" style="display:inline">
                        <input type="hidden" name="id" value="<?= $pacote->getId() ?>">
                        <button type="submit">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php require __DIR__ . '/../requires/footer.php'; ?>
