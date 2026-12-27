<?php

use MundoLinux\Sessao;

use function MundoLinux\e;

$logado = Sessao::usuario();
$pagina = basename($_SERVER['SCRIPT_NAME']);
$menu = ['index.php' => 'Início', 'conteudo.php' => 'Conteúdo', 'contato.php' => 'Contato'];
if ($logado === null) {
    $menu += ['cadastro.php' => 'Criar conta', 'login.php' => 'Entrar'];
} elseif ($logado['papel'] === 'admin') {
    $menu += ['painel.php' => 'Painel'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($titulo) ? e($titulo) . ' | ' : '' ?>Mundo Linux</title>
    <meta name="author" content="Jonathan Marcon">
    <meta name="description" content="Guia em português para quem está saindo do Windows e quer aprender Linux.">
    <meta name="theme-color" content="#1d1d1f">
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/app.js" defer></script>
</head>
<body>
<a class="pular" href="#principal">Pular para o conteúdo</a>
<header class="topo">
    <a class="logo" href="index.php">Mundo Linux</a>
    <button class="menu-botao" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav id="menu" class="menu" aria-label="Principal">
        <?php foreach ($menu as $destino => $rotulo): ?>
            <a href="<?= $destino ?>"<?= $destino === $pagina ? ' aria-current="page"' : '' ?>><?= $rotulo ?></a>
        <?php endforeach; ?>
        <?php if ($logado !== null): ?>
            <form action="logout.php" method="post">
                <input type="hidden" name="csrf" value="<?= Sessao::token() ?>">
                <button class="link" type="submit">Sair</button>
            </form>
        <?php endif; ?>
    </nav>
</header>
<main id="principal">
    <?php foreach (Sessao::avisos() as $aviso): ?>
        <p class="aviso aviso-<?= e($aviso['tipo']) ?>" role="<?= $aviso['tipo'] === 'erro' ? 'alert' : 'status' ?>"><?= e($aviso['texto']) ?></p>
    <?php endforeach; ?>
