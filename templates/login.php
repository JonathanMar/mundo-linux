<?php

use MundoLinux\Sessao;

use function MundoLinux\campo;
use function MundoLinux\e;

?>
<section class="estreito">
    <h1>Entrar</h1>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= Sessao::token() ?>">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" autocomplete="username" value="<?= e(campo('email')) ?>" required>
        <label for="senha">Senha</label>
        <input id="senha" name="senha" type="password" autocomplete="current-password" required>
        <button class="botao" type="submit">Entrar</button>
    </form>
    <p>Não tem uma conta? <a href="cadastro.php">Criar conta</a></p>
</section>
