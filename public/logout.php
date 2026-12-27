<?php

declare(strict_types=1);

use MundoLinux\Sessao;

use function MundoLinux\redirecionar;

require __DIR__ . '/../src/bootstrap.php';

Sessao::exigirPost();
Sessao::sair();
redirecionar('index.php');
