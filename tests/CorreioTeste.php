<?php

declare(strict_types=1);

namespace MundoLinux\Testes;

use MundoLinux\Correio;
use PHPUnit\Framework\TestCase;

final class CorreioTeste extends TestCase
{
    public function testMontaMensagemEmTextoPuroComRespostaParaOVisitante(): void
    {
        $correio = Correio::contato('Grace', 'grace@exemplo.com', "Dúvida\r\nBcc: alvo@exemplo.com", '<b>Olá</b>');

        self::assertTrue($correio->preSend());
        self::assertSame('text/plain', $correio->ContentType);
        self::assertStringContainsString('Reply-To: Grace <grace@exemplo.com>', $correio->getSentMIMEMessage());
        // Quebra de linha no assunto não pode criar um cabeçalho novo.
        self::assertDoesNotMatchRegularExpression('/^Bcc:/mi', $correio->getSentMIMEMessage());
    }
}
