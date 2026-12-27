<?php

use MundoLinux\Sessao;

use function MundoLinux\e;

?>
<h1>Usuários cadastrados</h1>
<p>Olá, <?= e($admin['nome']) ?>.</p>
<div class="tabela" tabindex="0" role="region" aria-label="Usuários cadastrados">
    <table>
        <thead>
            <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Papel</th><th>Cadastro</th><th>Ações</th></tr>
        </thead>
        <tbody>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= e($usuario['usuario_id']) ?></td>
                <td><?= e($usuario['nome']) ?></td>
                <td><?= e($usuario['email']) ?></td>
                <td><?= e($usuario['papel']) ?></td>
                <td><?= date('d/m/Y', (int) strtotime($usuario['data_cadastro'])) ?></td>
                <td class="acoes">
                    <a href="editar.php?id=<?= e($usuario['usuario_id']) ?>" aria-label="Editar <?= e($usuario['nome']) ?>">Editar</a>
                    <?php if ($usuario['usuario_id'] !== $admin['usuario_id']): ?>
                        <form action="deletar.php" method="post" data-confirmar="Excluir a conta de <?= e($usuario['nome']) ?>? Os comentários dela também serão apagados.">
                            <input type="hidden" name="csrf" value="<?= Sessao::token() ?>">
                            <input type="hidden" name="id" value="<?= e($usuario['usuario_id']) ?>">
                            <button class="link perigo" type="submit" aria-label="Excluir <?= e($usuario['nome']) ?>">Excluir</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
