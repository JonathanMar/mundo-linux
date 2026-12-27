<?php

declare(strict_types=1);

namespace MundoLinux;

final class Validador
{
    /** @return list<string> mensagens de erro; vazia quando os dados são válidos */
    public static function conta(string $nome, string $email, string $senha, bool $senhaObrigatoria = true): array
    {
        $erros = [];
        if ($nome === '' || mb_strlen($nome) > 100) {
            $erros[] = 'Informe um nome com até 100 caracteres.';
        }
        if (!self::email($email)) {
            $erros[] = 'Informe um e-mail válido.';
        }
        // O bcrypt ignora tudo depois do byte 72, por isso o limite em bytes.
        if (($senhaObrigatoria || $senha !== '') && (mb_strlen($senha) < 8 || strlen($senha) > 72)) {
            $erros[] = 'A senha precisa ter entre 8 e 72 caracteres.';
        }

        return $erros;
    }

    public static function email(string $email): bool
    {
        return strlen($email) <= 200 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
