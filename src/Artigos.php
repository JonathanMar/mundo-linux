<?php

declare(strict_types=1);

namespace MundoLinux;

/**
 * Catálogo de artigos. Para publicar um novo, crie templates/artigos/<slug>.php
 * e marque "publicado" como true.
 *
 * @phpstan-type Artigo array{titulo: string, comando: string, publicado: bool}
 */
final class Artigos
{
    /** @var array<string, Artigo> */
    private const CATALOGO = [
        'melhores-distribuicoes-linux' => [
            'titulo' => 'Melhor distribuição Linux para iniciantes',
            'comando' => 'cat /etc/os-release',
            'publicado' => true,
        ],
        'loja-de-aplicativos' => [
            'titulo' => 'Qual é a Windows Store do Linux?',
            'comando' => 'flatpak search editor',
            'publicado' => false,
        ],
        'editor-de-video' => [
            'titulo' => 'Melhor editor de vídeo open source',
            'comando' => 'sudo apt install openshot-qt',
            'publicado' => false,
        ],
        'fone-bluetooth' => [
            'titulo' => 'Fone de ouvido Bluetooth no Linux',
            'comando' => 'bluetoothctl scan on',
            'publicado' => false,
        ],
        'baixar-ubuntu' => [
            'titulo' => 'Como baixar o Ubuntu',
            'comando' => 'sha256sum -c SHA256SUMS',
            'publicado' => false,
        ],
        'o-que-e-kernel' => [
            'titulo' => 'O que é kernel?',
            'comando' => 'uname -r',
            'publicado' => false,
        ],
    ];

    /** @return array<string, Artigo> */
    public static function todos(): array
    {
        return self::CATALOGO;
    }

    /** @return Artigo|null */
    public static function publicado(string $slug): ?array
    {
        $artigo = self::CATALOGO[$slug] ?? null;

        return $artigo !== null && $artigo['publicado'] ? $artigo : null;
    }
}
