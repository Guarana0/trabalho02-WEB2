<?php require __DIR__ . '/../requires/header.php'; ?>

<div class="container">
    <form class="formulario card" method="post">
        <h1><?= $pacote ? 'Editar pacote' : 'Novo pacote' ?></h1>

        <?php if (!empty($erro)): ?>
            <p class="erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <label>Nome</label>
        <input type="text" name="nome" value="<?= $pacote ? htmlspecialchars($pacote->getNome()) : '' ?>" required>

        <label>Descrição</label>
        <textarea name="descricao" rows="5" required><?= $pacote ? htmlspecialchars($pacote->getDescricao()) : '' ?></textarea>

        <label>Imagem</label>
        <input type="text" name="imagem" value="<?= $pacote ? htmlspecialchars($pacote->getImagem()) : '' ?>" required>

        <label>Valor</label>
        <input type="number" name="valor" step="0.01" min="0" value="<?= $pacote ? $pacote->getValor() : '' ?>" required>

        <label>Quantidade disponível</label>
        <input type="number" name="disponivel" min="0" value="<?= $pacote ? $pacote->getQtdDisponivel() : '' ?>" required>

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
