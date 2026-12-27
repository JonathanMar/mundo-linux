<?php

declare(strict_types=1);

use MundoLinux\Banco;
use MundoLinux\Limitador;
use MundoLinux\Sessao;
use MundoLinux\Usuarios;

use function MundoLinux\campo;
use function MundoLinux\redirecionar;
use function MundoLinux\renderizar;

require __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Sessao::exigirPost();

    $email = campo('email');
    $limitador = new Limitador(Banco::conexao(), 'login', $email, $_SERVER['REMOTE_ADDR']);

    if ($limitador->bloqueado()) {
        http_response_code(429);
        Sessao::avisar('erro', 'Muitas tentativas. Aguarde 15 minutos e tente de novo.');
    } else {
        $usuario = (new Usuarios(Banco::conexao()))->autenticar($email, campo('senha'));
        if ($usuario !== null) {
            $limitador->limpar();
            Sessao::entrar($usuario);
            redirecionar($usuario['papel'] === 'admin' ? 'painel.php' : 'conteudo.php');
        }
        $limitador->registrar();
        http_response_code(422);
        Sessao::avisar('erro', 'E-mail ou senha incorretos.');
    }
}

renderizar('login', ['titulo' => 'Entrar']);
