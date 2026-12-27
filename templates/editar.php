<?php

use MundoLinux\Sessao;

use function MundoLinux\campo;
use function MundoLinux\e;

$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
?>
<section class="estreito">
    <h1>Editar conta</h1>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= Sessao::token() ?>">
        <label for="nome">Nome</label>
        <input id="nome" name="nome" maxlength="100" value="<?= e($enviado ? campo('nome') : $conta['nome']) ?>" required>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" maxlength="200" value="<?= e($enviado ? campo('email') : $conta['email']) ?>" required>
        <label for="senha">Nova senha</label>
        <input id="senha" name="senha" type="password" autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="dica-senha">
        <small id="dica-senha">Deixe em branco para manter a senha atual.</small>
        <button class="botao" type="submit">Salvar</button>
    </form>
    <p><a href="painel.php">Voltar ao painel</a></p>
</section>
