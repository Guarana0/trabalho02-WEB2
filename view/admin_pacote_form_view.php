<?php require __DIR__ . '/../requires/header.php'; ?>

<?php
$pacote = $pacote ?? null;
$categoriasSelecionadas = array_map('intval', $categoriasSelecionadas ?? []);
if ($pacote && empty($categoriasSelecionadas) && method_exists($pacote, 'getCategorias')) {
    foreach ((array) $pacote->getCategorias() as $cat) {
        if (is_array($cat) && isset($cat['id'])) {
            $categoriasSelecionadas[] = (int) $cat['id'];
        } elseif (is_object($cat) && method_exists($cat, 'getId')) {
            $categoriasSelecionadas[] = (int) $cat->getId();
        } elseif (is_numeric($cat)) {
            $categoriasSelecionadas[] = (int) $cat;
        }
    }
}
?>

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

        <div class="mb-3">
            <label class="form-label d-block">Categorias</label>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($categorias ?? [] as $categoria): ?>
                    <?php
                    $catId = is_array($categoria) ? (int) $categoria['id'] : (int) $categoria->getId();
                    $catNome = is_array($categoria) ? (string) $categoria['nome'] : (string) $categoria->getNome();
                    $marcado = in_array($catId, $categoriasSelecionadas, true);
                    $inputId = 'cat_' . $catId;
                    ?>
                    <input
                        type="checkbox"
                        class="btn-check"
                        id="<?= $inputId ?>"
                        name="categorias[]"
                        value="<?= $catId ?>"
                        autocomplete="off"
                        <?= $marcado ? 'checked' : '' ?>
                    >
                    <label class="btn btn-outline-primary rounded-pill px-3" for="<?= $inputId ?>">
                        <?= htmlspecialchars($catNome) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <button class="botao" type="submit">Salvar</button>
    </form>
</div>

<?php require __DIR__ . '/../requires/footer.php'; ?>