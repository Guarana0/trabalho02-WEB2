<?php require __DIR__ . '/../requires/header.php'; ?>

<div class="container">
    <form class="formulario card" method="post">
        <h1>Entrar</h1>

        <?php if (!empty($mensagem)): ?>
            <p class="alerta"><?= htmlspecialchars($mensagem) ?></p>
        <?php endif; ?>

        <?php if (!empty($erro)): ?>
            <p class="erro"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <label>E-mail</label>
        <input type="email" name="email" required>

        <label>Senha</label>
        <input type="password" name="senha" required>

        <button class="botao" type="submit">Entrar</button>

        <p><a href="index.php?acao=cadastro">Criar conta</a></p>
    </form>
</div>

<?php require __DIR__ . '/../requires/footer.php'; ?>
