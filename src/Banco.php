<?php

declare(strict_types=1);

namespace MundoLinux;

use PDO;

final class Banco
{
    private static ?PDO $conexao = null;

    public static function conexao(): PDO
    {
        return self::$conexao ??= new PDO(
            sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                config('DB_HOST', '127.0.0.1'),
                config('DB_PORT', '3306'),
                config('DB_NAME', 'mundo_linux'),
            ),
            config('DB_USER'),
            config('DB_PASSWORD'),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '-03:00'",
            ],
        );
    }
}
