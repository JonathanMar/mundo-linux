<?php

declare(strict_types=1);

use MundoLinux\Banco;
use MundoLinux\Sessao;
use MundoLinux\Usuarios;
use MundoLinux\Validador;

use function MundoLinux\abortar;
use function MundoLinux\campo;
use function MundoLinux\redirecionar;
use function MundoLinux\renderizar;

require __DIR__ . '/../src/bootstrap.php';

$admin = Sessao::exigirAdmin();
$usuarios = new Usuarios(Banco::conexao());
$id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$conta = $usuarios->porId($id) ?? abortar(404, 'Usuário não encontrado');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Sessao::exigirPost();

    [$nome, $email, $senha] = [campo('nome'), campo('email'), campo('senha')];
    $erros = Validador::conta($nome, $email, $senha, senhaObrigatoria: false);
    if ($erros === [] && !$usuarios->atualizar($id, $nome, $email, $senha)) {
        $erros[] = 'Já existe uma conta com este e-mail.';
    }
    if ($erros === []) {
        $atualizada = $usuarios->porId($id);
        if ($id === $admin['usuario_id'] && $atualizada !== null) {
            Sessao::entrar($atualizada);
        }
        Sessao::avisar('sucesso', 'Conta atualizada.');
        redirecionar('painel.php');
    }

    http_response_code(422);
    foreach ($erros as $erro) {
        Sessao::avisar('erro', $erro);
    }
}

renderizar('editar', ['titulo' => 'Editar conta', 'conta' => $conta]);
