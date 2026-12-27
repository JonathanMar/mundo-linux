<?php

declare(strict_types=1);

use MundoLinux\Banco;
use MundoLinux\Correio;
use MundoLinux\Limitador;
use MundoLinux\Sessao;
use MundoLinux\Validador;
use PHPMailer\PHPMailer\Exception as ErroDeCorreio;

use function MundoLinux\campo;
use function MundoLinux\redirecionar;
use function MundoLinux\renderizar;

require __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Sessao::exigirPost();

    [$nome, $email, $assunto, $mensagem] = [campo('nome'), campo('email'), campo('assunto'), campo('mensagem')];
    $limitador = new Limitador(Banco::conexao(), 'contato', $_SERVER['REMOTE_ADDR']);

    if ($nome === '' || $assunto === '' || $mensagem === '' || !Validador::email($email)) {
        http_response_code(422);
        Sessao::avisar('erro', 'Preencha todos os campos com um e-mail válido.');
    } elseif (mb_strlen($nome) > 100 || mb_strlen($assunto) > 150 || mb_strlen($mensagem) > 5000) {
        http_response_code(422);
        Sessao::avisar('erro', 'A mensagem passou do tamanho permitido.');
    } elseif ($limitador->bloqueado()) {
        http_response_code(429);
        Sessao::avisar('erro', 'Muitas mensagens seguidas. Aguarde 15 minutos e tente de novo.');
    } else {
        $limitador->registrar();
        try {
            Correio::contato($nome, $email, $assunto, $mensagem)->send();
            Sessao::avisar('sucesso', 'Mensagem enviada. Obrigado pelo contato!');
            redirecionar('contato.php');
        } catch (ErroDeCorreio $erro) {
            error_log((string) $erro);
            http_response_code(503);
            Sessao::avisar('erro', 'Não foi possível enviar agora. Seu texto continua no formulário; tente mais tarde.');
        }
    }
}

renderizar('contato', ['titulo' => 'Contato']);
