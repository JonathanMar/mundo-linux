<?php

use MundoLinux\Sessao;

use function MundoLinux\campo;
use function MundoLinux\e;

?>
<section class="estreito">
    <h1>Contato</h1>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= Sessao::token() ?>">
        <label for="nome">Nome</label>
        <input id="nome" name="nome" autocomplete="name" maxlength="100" value="<?= e(campo('nome')) ?>" required>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" autocomplete="email" maxlength="200" value="<?= e(campo('email')) ?>" required>
        <label for="assunto">Assunto</label>
        <input id="assunto" name="assunto" maxlength="150" value="<?= e(campo('assunto')) ?>" required>
        <label for="mensagem">Mensagem</label>
        <textarea id="mensagem" name="mensagem" rows="6" maxlength="5000" required><?= e(campo('mensagem')) ?></textarea>
        <button class="botao" type="submit">Enviar mensagem</button>
    </form>
</section>
