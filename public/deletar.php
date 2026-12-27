<?php

declare(strict_types=1);

use MundoLinux\Banco;
use MundoLinux\Sessao;
use MundoLinux\Usuarios;

use function MundoLinux\campo;
use function MundoLinux\redirecionar;

require __DIR__ . '/../src/bootstrap.php';

Sessao::exigirPost();
$admin = Sessao::exigirAdmin();

$id = (int) campo('id');
if ($id === $admin['usuario_id']) {
    Sessao::avisar('erro', 'Você não pode excluir a própria conta.');
} else {
    (new Usuarios(Banco::conexao()))->excluir($id);
    Sessao::avisar('sucesso', 'Conta excluída.');
}

redirecionar('painel.php');
