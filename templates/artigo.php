<?php

use MundoLinux\Comentarios;
use MundoLinux\Sessao;

use function MundoLinux\e;

?>
<article class="artigo">
    <h1><?= e($titulo) ?></h1>
    <?php require __DIR__ . '/artigos/' . $slug . '.php'; ?>
</article>

<section class="artigo" aria-labelledby="titulo-comentarios">
    <h2 id="titulo-comentarios">Comentários</h2>
    <?php if ($logado !== null): ?>
        <form action="comentar.php" method="post">
            <input type="hidden" name="csrf" value="<?= Sessao::token() ?>">
            <input type="hidden" name="artigo" value="<?= e($slug) ?>">
            <label for="texto">Seu comentário</label>
            <textarea id="texto" name="texto" rows="4" maxlength="<?= Comentarios::TAMANHO_MAXIMO ?>" required></textarea>
            <button class="botao" type="submit">Comentar</button>
        </form>
    <?php else: ?>
        <p><a href="login.php">Entre</a> ou <a href="cadastro.php">crie uma conta</a> para comentar.</p>
    <?php endif; ?>

    <?php foreach ($comentarios as $comentario): ?>
        <div class="comentario">
            <p><strong><?= e($comentario['nome']) ?></strong>
                <time datetime="<?= e(substr($comentario['data_comentario'], 0, 10)) ?>"><?= date('d/m/Y', (int) strtotime($comentario['data_comentario'])) ?></time></p>
            <p><?= nl2br(e($comentario['texto'])) ?></p>
        </div>
    <?php endforeach; ?>
    <?php if ($comentarios === []): ?>
        <p>Ainda não há comentários. Seja o primeiro a comentar!</p>
    <?php endif; ?>
</section>
