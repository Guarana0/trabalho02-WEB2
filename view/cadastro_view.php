<?php require __DIR__ . '/../requires/header.php'; ?>

<div class="container">
    <form class="formulario card" method="post">
        <h1>Criar conta</h1>

        <?php if (!empty($erro)): ?>
            <p class="erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <label>Nome</label>
        <input type="text" name="nome" required>

        <label>E-mail</label>
        <input type="email" name="email" required>

        <label>Senha</label>
        <input type="password" name="senha" minlength="6" required>

        <button class="botao" type="submit">Cadastrar</button>

        <p><a href="index.php?acao=login">Já tenho conta</a></p>
    </form>
</div>

<?php require __DIR__ . '/../requires/footer.php'; ?>
