<?php

declare(strict_types=1);

use MundoLinux\Banco;
use MundoLinux\Sessao;
use MundoLinux\Usuarios;
use MundoLinux\Validador;

use function MundoLinux\campo;
use function MundoLinux\redirecionar;
use function MundoLinux\renderizar;

require __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Sessao::exigirPost();

    [$nome, $email, $senha] = [campo('nome'), campo('email'), campo('senha')];
    $erros = Validador::conta($nome, $email, $senha);
    if ($erros === [] && !(new Usuarios(Banco::conexao()))->criar($nome, $email, $senha)) {
        $erros[] = 'Já existe uma conta com este e-mail.';
    }
    if ($erros === []) {
        Sessao::avisar('sucesso', 'Conta criada. Agora é só entrar.');
        redirecionar('login.php');
    }

    http_response_code(422);
    foreach ($erros as $erro) {
        Sessao::avisar('erro', $erro);
    }
}

renderizar('cadastro', ['titulo' => 'Criar conta']);
