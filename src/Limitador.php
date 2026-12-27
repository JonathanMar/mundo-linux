<?php

declare(strict_types=1);

namespace MundoLinux;

use PDO;

/** Limita tentativas repetidas (login, contato) em uma janela de 15 minutos. */
final class Limitador
{
    public const MAXIMO = 5;

    private readonly string $chave;

    public function __construct(private readonly PDO $pdo, string ...$partes)
    {
        $this->chave = hash('sha256', mb_strtolower(implode('|', $partes)));
    }

    public function bloqueado(): bool
    {
        $consulta = $this->pdo->prepare(
            'SELECT COUNT(*) FROM tentativa WHERE chave = ? AND criada_em > NOW() - INTERVAL 15 MINUTE',
        );
        $consulta->execute([$this->chave]);

        return (int) $consulta->fetchColumn() >= self::MAXIMO;
    }

    public function registrar(): void
    {
        $this->pdo->prepare('DELETE FROM tentativa WHERE criada_em < NOW() - INTERVAL 1 DAY')->execute();
        $this->pdo->prepare('INSERT INTO tentativa (chave) VALUES (?)')->execute([$this->chave]);
    }

    public function limpar(): void
    {
        $this->pdo->prepare('DELETE FROM tentativa WHERE chave = ?')->execute([$this->chave]);
    }
}
