<?php

declare(strict_types=1);

use MundoLinux\Artigos;
use MundoLinux\Banco;
use MundoLinux\Comentarios;
use MundoLinux\Sessao;

use function MundoLinux\abortar;
use function MundoLinux\campo;
use function MundoLinux\redirecionar;

require __DIR__ . '/../src/bootstrap.php';

Sessao::exigirPost();
$usuario = Sessao::exigirLogin();

$slug = campo('artigo');
Artigos::publicado($slug) ?? abortar(404, 'Artigo não encontrado');

$texto = campo('texto');
if ($texto === '' || mb_strlen($texto) > Comentarios::TAMANHO_MAXIMO) {
    Sessao::avisar('erro', 'Escreva um comentário com até ' . Comentarios::TAMANHO_MAXIMO . ' caracteres.');
} else {
    (new Comentarios(Banco::conexao()))->criar($usuario['usuario_id'], $slug, $texto);
    Sessao::avisar('sucesso', 'Comentário publicado.');
}

redirecionar('artigo.php?slug=' . urlencode($slug));
