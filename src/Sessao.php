<?php

declare(strict_types=1);

namespace MundoLinux;

/** @phpstan-import-type Usuario from Usuarios */
final class Sessao
{
    public static function iniciar(): void
    {
        session_name('mundo_linux');
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure' => !empty($_SERVER['HTTPS']) || config('APP_HTTPS') === 'true',
            'use_strict_mode' => true,
        ]);
    }

    /** @param Usuario $usuario */
    public static function entrar(array $usuario): void
    {
        session_regenerate_id(true);
        $_SESSION = ['usuario_id' => $usuario['usuario_id'], 'selo' => self::selo($usuario)];
    }

    public static function sair(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    /**
     * Relê o usuário no banco: conta excluída, papel alterado ou senha trocada valem na hora.
     *
     * @return Usuario|null
     */
    public static function usuario(): ?array
    {
        if (!isset($_SESSION['usuario_id'])) {
            return null;
        }
        $usuario = (new Usuarios(Banco::conexao()))->porId((int) $_SESSION['usuario_id']);
        if ($usuario === null || !hash_equals(self::selo($usuario), (string) $_SESSION['selo'])) {
            self::sair();

            return null;
        }

        return $usuario;
    }

    /** @return Usuario */
    public static function exigirLogin(): array
    {
        $usuario = self::usuario();
        if ($usuario === null) {
            self::avisar('erro', 'Faça login para continuar.');
            redirecionar('login.php');
        }

        return $usuario;
    }

    /** @return Usuario */
    public static function exigirAdmin(): array
    {
        $usuario = self::exigirLogin();
        if ($usuario['papel'] !== 'admin') {
            abortar(403, 'Esta área é só para administradores');
        }

        return $usuario;
    }

    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    /** Garante que a requisição é um POST vindo de um formulário do próprio site. */
    public static function exigirPost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            abortar(405, 'Método não permitido');
        }
        if (!hash_equals(self::token(), campo('csrf'))) {
            abortar(403, 'Sua sessão expirou. Volte e envie o formulário de novo');
        }
    }

    public static function avisar(string $tipo, string $texto): void
    {
        $_SESSION['avisos'][] = ['tipo' => $tipo, 'texto' => $texto];
    }

    /** @return list<array{tipo: string, texto: string}> */
    public static function avisos(): array
    {
        $avisos = $_SESSION['avisos'] ?? [];
        unset($_SESSION['avisos']);

        return $avisos;
    }

    /** @param Usuario $usuario */
    private static function selo(array $usuario): string
    {
        return hash('sha256', $usuario['senha_hash']);
    }
}
