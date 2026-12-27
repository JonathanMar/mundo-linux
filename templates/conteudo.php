<?php

use function MundoLinux\e;

?>
<h1>Conteúdo</h1>
<ul class="grade">
    <?php foreach ($artigos as $slug => $artigo): ?>
        <li class="cartao<?= $artigo['publicado'] ? '' : ' cartao-breve' ?>">
            <pre class="terminal" aria-hidden="true"><code><b>$</b> <?= e($artigo['comando']) ?></code></pre>
            <h2>
                <?php if ($artigo['publicado']): ?>
                    <a href="artigo.php?slug=<?= e($slug) ?>"><?= e($artigo['titulo']) ?></a>
                <?php else: ?>
                    <?= e($artigo['titulo']) ?>
                <?php endif; ?>
            </h2>
            <?php if (!$artigo['publicado']): ?><p>Em breve</p><?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
