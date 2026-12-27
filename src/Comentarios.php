<?php

declare(strict_types=1);

namespace MundoLinux;

use PDO;

final class Comentarios
{
    public const TAMANHO_MAXIMO = 1000;

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function criar(int $usuarioId, string $artigo, string $texto): void
    {
        $this->pdo
            ->prepare('INSERT INTO comentario (usuario_id, artigo, texto) VALUES (?, ?, ?)')
            ->execute([$usuarioId, $artigo, $texto]);
    }

    /** @return list<array{texto: string, nome: string, data_comentario: string}> */
    public function doArtigo(string $artigo): array
    {
        $consulta = $this->pdo->prepare(
            'SELECT c.texto, u.nome, c.data_comentario
               FROM comentario c
               JOIN usuario u ON u.usuario_id = c.usuario_id
              WHERE c.artigo = ?
              ORDER BY c.comentario_id DESC
              LIMIT 100',
        );
        $consulta->execute([$artigo]);

        /** @var list<array{texto: string, nome: string, data_comentario: string}> */
        return $consulta->fetchAll();
    }
}
