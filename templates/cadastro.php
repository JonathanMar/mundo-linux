<?php

use MundoLinux\Sessao;

use function MundoLinux\campo;
use function MundoLinux\e;

?>
<section class="estreito">
    <h1>Criar conta</h1>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= Sessao::token() ?>">
        <label for="nome">Nome</label>
        <input id="nome" name="nome" autocomplete="name" maxlength="100" value="<?= e(campo('nome')) ?>" required>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" autocomplete="username" maxlength="200" value="<?= e(campo('email')) ?>" required>
        <label for="senha">Senha</label>
        <input id="senha" name="senha" type="password" autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="dica-senha" required>
        <small id="dica-senha">Pelo menos 8 caracteres.</small>
        <button class="botao" type="submit">Criar conta</button>
    </form>
    <p>Já tem uma conta? <a href="login.php">Entrar</a></p>
</section>
