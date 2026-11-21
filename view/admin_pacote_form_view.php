<?php require __DIR__ . '/../requires/header.php'; ?>

<div class="container">
    <form class="formulario card" method="post">
        <?php if ($pacote): ?>
            <h1>Editar pacote</h1>
        <?php else: ?>
            <h1>Novo pacote</h1>
        <?php endif; ?>

        <?php if (!empty($erro)): ?>
            <p class="erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <label>Nome</label>
        <?php if ($pacote): ?>
            <input type="text" name="nome" value="<?= htmlspecialchars($pacote->getNome()) ?>" required>
        <?php else: ?>
            <input type="text" name="nome" value="" required>
        <?php endif; ?>

        <label>Descrição</label>
        <?php if ($pacote): ?>
            <textarea name="descricao" rows="5" required><?= htmlspecialchars($pacote->getDescricao()) ?></textarea>
        <?php else: ?>
            <textarea name="descricao" rows="5" required></textarea>
        <?php endif; ?>

        <label>Imagem</label>
        <?php if ($pacote): ?>
            <input type="text" name="imagem" value="<?= htmlspecialchars($pacote->getImagem()) ?>" required>
        <?php else: ?>
            <input type="text" name="imagem" value="" required>
        <?php endif; ?>

        <label>Valor</label>
        <?php if ($pacote): ?>
            <input type="number" name="valor" step="0.01" min="0" value="<?= $pacote->getValor() ?>" required>
        <?php else: ?>
            <input type="number" name="valor" step="0.01" min="0" value="" required>
        <?php endif; ?>

        <label>Quantidade disponível</label>
        <?php if ($pacote): ?>
            <input type="number" name="disponivel" min="0" value="<?= $pacote->getQtdDisponivel() ?>" required>
        <?php else: ?>
            <input type="number" name="disponivel" min="0" value="" required>
        <?php endif; ?>

        <label>Categorias</label>
        <select name="categorias[]" multiple>
            <option value="praia">Praia</option>
            <option value="cidade">Cidade</option>
            <option value="natureza">Natureza</option>
        </select>

        <button class="botao" type="submit">Salvar</button>
    </form>
</div>

<?php require __DIR__ . '/../requires/footer.php'; ?>
