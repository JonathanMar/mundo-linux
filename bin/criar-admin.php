<?php

/** Uso: php bin/criar-admin.php "Nome" email@exemplo.com  (a senha é pedida em seguida) */

declare(strict_types=1);

use MundoLinux\Banco;
use MundoLinux\Usuarios;
use MundoLinux\Validador;

require __DIR__ . '/../vendor/autoload.php';

[$nome, $email] = [trim($argv[1] ?? ''), trim($argv[2] ?? '')];

fwrite(STDERR, 'Senha do administrador: ');
$interativo = stream_isatty(STDIN);
if ($interativo) {
    shell_exec('stty -echo');
}
$senha = trim((string) fgets(STDIN));
if ($interativo) {
    shell_exec('stty echo');
}
fwrite(STDERR, PHP_EOL);

$erros = Validador::conta($nome, $email, $senha);
if ($erros === [] && !(new Usuarios(Banco::conexao()))->criar($nome, $email, $senha, 'admin')) {
    $erros[] = 'Já existe uma conta com este e-mail.';
}
if ($erros !== []) {
    fwrite(STDERR, implode(PHP_EOL, $erros) . PHP_EOL);
    exit(1);
}

echo "Administrador {$email} criado.", PHP_EOL;
