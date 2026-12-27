<?php

declare(strict_types=1);

namespace MundoLinux;

use PDO;
use PDOException;

/**
 * @phpstan-type Usuario array{usuario_id: int, nome: string, email: string, senha_hash: string, papel: string, data_cadastro: string}
 */
final class Usuarios
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @phpstan-impure
     * @return Usuario|null
     */
    public function porId(int $id): ?array
    {
        return $this->buscar('usuario_id', $id);
    }

    /** @return Usuario|null */
    public function autenticar(string $email, string $senha): ?array
    {
        $usuario = $this->buscar('email', $email);
        if ($usuario === null) {
            // Gasta o mesmo tempo de uma verificação real, para não revelar quais e-mails existem.
            $descartado = password_hash($senha, PASSWORD_DEFAULT);

            return null;
        }

        return password_verify($senha, $usuario['senha_hash']) ? $usuario : null;
    }

    /** @return list<Usuario> */
    public function todos(): array
    {
        $consulta = $this->pdo->prepare('SELECT * FROM usuario ORDER BY usuario_id');
        $consulta->execute();

        /** @var list<Usuario> */
        return $consulta->fetchAll();
    }

    /** @return bool false quando o e-mail já está em uso */
    public function criar(string $nome, string $email, string $senha, string $papel = 'leitor'): bool
    {
        return $this->gravar(
            'INSERT INTO usuario (nome, email, senha_hash, papel) VALUES (?, ?, ?, ?)',
            [$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $papel],
        );
    }

    /**
     * Senha vazia mantém a senha atual.
     *
     * @return bool false quando o e-mail já está em uso
     */
    public function atualizar(int $id, string $nome, string $email, string $senha = ''): bool
    {
        if ($senha === '') {
            return $this->gravar('UPDATE usuario SET nome = ?, email = ? WHERE usuario_id = ?', [$nome, $email, $id]);
        }

        return $this->gravar(
            'UPDATE usuario SET nome = ?, email = ?, senha_hash = ? WHERE usuario_id = ?',
            [$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $id],
        );
    }

    public function excluir(int $id): void
    {
        $this->pdo->prepare('DELETE FROM usuario WHERE usuario_id = ?')->execute([$id]);
    }

    /**
     * @param 'usuario_id'|'email' $coluna
     * @return Usuario|null
     */
    private function buscar(string $coluna, int|string $valor): ?array
    {
        $consulta = $this->pdo->prepare("SELECT * FROM usuario WHERE {$coluna} = ?");
        $consulta->execute([$valor]);

        /** @var Usuario|false $usuario */
        $usuario = $consulta->fetch();

        return $usuario ?: null;
    }

    /** @param list<int|string> $valores */
    private function gravar(string $sql, array $valores): bool
    {
        try {
            return $this->pdo->prepare($sql)->execute($valores);
        } catch (PDOException $erro) {
            // 1062: a chave única do e-mail decide, sem corrida entre consultar e gravar.
            if (($erro->errorInfo[1] ?? null) === 1062) {
                return false;
            }
            throw $erro;
        }
    }
}
