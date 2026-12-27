<?php

declare(strict_types=1);

use MundoLinux\Banco;
use MundoLinux\Sessao;
use MundoLinux\Usuarios;

use function MundoLinux\renderizar;

require __DIR__ . '/../src/bootstrap.php';

$admin = Sessao::exigirAdmin();

renderizar('painel', [
    'titulo' => 'Painel',
    'admin' => $admin,
    'usuarios' => (new Usuarios(Banco::conexao()))->todos(),
]);
