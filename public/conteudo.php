<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

MundoLinux\renderizar('conteudo', ['titulo' => 'Conteúdo', 'artigos' => MundoLinux\Artigos::todos()]);
