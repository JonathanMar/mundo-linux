<?php

declare(strict_types=1);

namespace MundoLinux;

/** Escapa texto para uso em HTML, inclusive dentro de atributos. */
function e(string|int|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Lê uma configuração do ambiente e, na falta dela, do arquivo .env. */
function config(string $chave, string $padrao = ''): string
{
    static $arquivo = null;
    if ($arquivo === null) {
        $caminho = __DIR__ . '/../.env';
        $lido = is_file($caminho) ? parse_ini_file($caminho, false, INI_SCANNER_RAW) : [];
        $arquivo = $lido === false ? [] : $lido;
    }

    $ambiente = getenv($chave);

    return $ambiente !== false ? $ambiente : (string) ($arquivo[$chave] ?? $padrao);
}

/** Campo de formulário como texto. Arrays e campos ausentes viram string vazia. */
function campo(string $nome): string
{
    $valor = $_POST[$nome] ?? '';

    return is_string($valor) ? trim($valor) : '';
}

function redirecionar(string $destino): never
{
    header('Location: ' . $destino, true, 303);
    exit;
}

function abortar(int $status, string $mensagem): never
{
    http_response_code($status);
    renderizar('erro', ['titulo' => $mensagem, 'status' => $status]);
    exit;
}

/** @param array<string, mixed> $dados */
function renderizar(string $visao, array $dados = []): void
{
    extract($dados, EXTR_SKIP);
    require __DIR__ . '/../templates/cabecalho.php';
    require __DIR__ . '/../templates/' . $visao . '.php';
    require __DIR__ . '/../templates/rodape.php';
}
