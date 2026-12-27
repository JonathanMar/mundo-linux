<?php

declare(strict_types=1);

use MundoLinux\Artigos;
use MundoLinux\Banco;
use MundoLinux\Comentarios;

use function MundoLinux\abortar;
use function MundoLinux\renderizar;

require __DIR__ . '/../src/bootstrap.php';

$slug = is_string($_GET['slug'] ?? null) ? $_GET['slug'] : '';
$artigo = Artigos::publicado($slug) ?? abortar(404, 'Artigo não encontrado');

renderizar('artigo', [
    'titulo' => $artigo['titulo'],
    'slug' => $slug,
    'comentarios' => (new Comentarios(Banco::conexao()))->doArtigo($slug),
]);
