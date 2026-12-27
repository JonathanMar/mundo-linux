<?php

declare(strict_types=1);

namespace MundoLinux;

use PHPMailer\PHPMailer\PHPMailer;

final class Correio
{
    /** Monta a mensagem do formulário de contato em texto puro. */
    public static function contato(string $nome, string $email, string $assunto, string $mensagem): PHPMailer
    {
        $correio = new PHPMailer(true);
        $correio->isSMTP();
        $correio->CharSet = PHPMailer::CHARSET_UTF8;
        $correio->Timeout = 10;
        $correio->Host = config('MAIL_HOST', '127.0.0.1');
        $correio->Port = (int) config('MAIL_PORT', '1025');
        $correio->Username = config('MAIL_USER');
        $correio->Password = config('MAIL_PASSWORD');
        $correio->SMTPAuth = $correio->Username !== '';
        // Sem usuário configurado é o Mailpit local; com usuário, TLS é obrigatório.
        $correio->SMTPSecure = $correio->SMTPAuth ? PHPMailer::ENCRYPTION_STARTTLS : '';
        $correio->SMTPAutoTLS = $correio->SMTPAuth;

        $correio->setFrom(config('MAIL_FROM', 'site@mundolinux.example'), 'Mundo Linux');
        $correio->addAddress(config('MAIL_TO', 'contato@mundolinux.example'));
        $correio->addReplyTo($email, $nome);
        $correio->Subject = '[Contato] ' . $assunto;
        $correio->Body = "Nome: {$nome}\nE-mail: {$email}\n\n{$mensagem}\n";

        return $correio;
    }
}
