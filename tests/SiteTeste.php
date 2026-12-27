<?php

declare(strict_types=1);

namespace MundoLinux\Testes;

use MundoLinux\Banco;
use MundoLinux\Limitador;
use MundoLinux\Usuarios;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Percorre o site de verdade: servidor embutido do PHP e banco MySQL/MariaDB. */
final class SiteTeste extends TestCase
{
    private const ENDERECO = '127.0.0.1:8123';
    private const SENHA = 'senha-segura-123';
    private const ARTIGO = 'artigo.php?slug=melhores-distribuicoes-linux';

    /** @var resource */
    private static $servidor;
    private static PDO $pdo;

    public static function setUpBeforeClass(): void
    {
        self::$pdo = Banco::conexao();
        self::$pdo->exec('DROP TABLE IF EXISTS comentario, tentativa, usuario');
        self::$pdo->exec((string) file_get_contents(__DIR__ . '/../database/schema.sql'));
        // Fecha a conexão usada no schema, que tem resultados múltiplos pendentes.
        self::$pdo = new PDO(
            sprintf('mysql:host=%s;port=%s;dbname=mundo_linux_teste;charset=utf8mb4', \MundoLinux\config('DB_HOST'), \MundoLinux\config('DB_PORT', '3306')),
            \MundoLinux\config('DB_USER'),
            \MundoLinux\config('DB_PASSWORD'),
        );

        $processo = proc_open(
            [PHP_BINARY, '-S', self::ENDERECO, '-t', __DIR__ . '/../public'],
            [['file', '/dev/null', 'r'], ['file', '/dev/null', 'w'], ['file', '/dev/null', 'w']],
            $canos,
        );
        self::assertIsResource($processo);
        self::$servidor = $processo;
        for ($i = 0; $i < 50 && !@fsockopen('127.0.0.1', 8123); $i++) {
            usleep(100_000);
        }
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$servidor);
    }

    protected function setUp(): void
    {
        self::$pdo->exec('DELETE FROM tentativa');
        self::$pdo->exec('DELETE FROM usuario');
        $usuarios = new Usuarios(self::$pdo);
        $usuarios->criar('Ada', 'admin@exemplo.com', self::SENHA, 'admin');
        $usuarios->criar('Linus', 'leitor@exemplo.com', self::SENHA);
    }

    /** @return list<array{string, int}> */
    public static function paginas(): array
    {
        return [
            ['index.php', 200], ['conteudo.php', 200], ['contato.php', 200], ['login.php', 200],
            ['cadastro.php', 200], [self::ARTIGO, 200],
            ['artigo.php?slug=o-que-e-kernel', 404], ['artigo.php?slug=../login', 404], ['artigo.php?slug[]=x', 404],
        ];
    }

    #[DataProvider('paginas')]
    public function testPaginasPublicas(string $caminho, int $status): void
    {
        $pagina = $this->visitante()->abrir($caminho);

        self::assertSame($status, $pagina->status);
        self::assertStringContainsString('</html>', $pagina->corpo);
        self::assertStringContainsString("default-src 'self'", $pagina->cabecalhos);
    }

    public function testLinksInternosFuncionam(): void
    {
        $visitante = $this->visitante();
        foreach (['index.php', 'conteudo.php', self::ARTIGO] as $origem) {
            preg_match_all('/(?:href|src)="([^"#]+)"/', $visitante->abrir($origem)->corpo, $links);
            self::assertNotEmpty($links[1]);
            foreach (array_unique($links[1]) as $link) {
                self::assertSame(200, $visitante->abrir(html_entity_decode($link))->status, "{$link} em {$origem}");
            }
        }
    }

    public function testCadastroLoginELogout(): void
    {
        $pessoa = $this->visitante()->abrir('cadastro.php');
        $pessoa->enviar('cadastro.php', ['nome' => 'Grace', 'email' => 'grace@exemplo.com', 'senha' => self::SENHA]);
        self::assertSame('login.php', $pessoa->destino);
        self::assertStringContainsString('Conta criada', $pessoa->abrir('login.php')->corpo);

        $pessoa->enviar('login.php', ['email' => 'grace@exemplo.com', 'senha' => self::SENHA]);
        self::assertSame('conteudo.php', $pessoa->destino);
        self::assertStringContainsString('Sair', $pessoa->abrir('index.php')->corpo);

        $pessoa->enviar('logout.php', []);
        self::assertStringNotContainsString('Sair', $pessoa->abrir('index.php')->corpo);
    }

    public function testCadastroRecusaDadosInvalidosEEmailRepetido(): void
    {
        $pessoa = $this->visitante()->abrir('cadastro.php');
        $pessoa->enviar('cadastro.php', ['nome' => '', 'email' => 'x', 'senha' => 'curta']);
        self::assertSame(422, $pessoa->status);

        $pessoa->enviar('cadastro.php', ['nome' => 'Outro', 'email' => 'LEITOR@exemplo.com', 'senha' => self::SENHA]);
        self::assertSame(422, $pessoa->status);
        self::assertStringContainsString('Já existe uma conta', $pessoa->corpo);
    }

    public function testSenhaEGuardadaComHashForte(): void
    {
        $hash = (string) self::$pdo->query('SELECT senha_hash FROM usuario LIMIT 1')->fetchColumn();

        self::assertTrue(password_verify(self::SENHA, $hash));
        self::assertNotSame(0, password_get_info($hash)['algo']);
    }

    public function testLoginNaoAceitaInjecaoDeSql(): void
    {
        $invasor = $this->visitante()->abrir('login.php');
        $invasor->enviar('login.php', ['email' => "' OR 1=1 -- ", 'senha' => "' OR '1'='1"]);

        self::assertSame(422, $invasor->status);
    }

    public function testLoginBloqueiaDepoisDeVariasTentativas(): void
    {
        $invasor = $this->visitante()->abrir('login.php');
        for ($i = 0; $i < Limitador::MAXIMO; $i++) {
            $invasor->enviar('login.php', ['email' => 'admin@exemplo.com', 'senha' => 'errada']);
            self::assertSame(422, $invasor->status);
        }
        $invasor->enviar('login.php', ['email' => 'admin@exemplo.com', 'senha' => self::SENHA]);

        self::assertSame(429, $invasor->status);
    }

    public function testAreaAdministrativaExigeAdmin(): void
    {
        $id = $this->id('leitor@exemplo.com');
        $visitante = $this->visitante();
        $leitor = $this->logado('leitor@exemplo.com');

        foreach (['painel.php', "editar.php?id={$id}"] as $pagina) {
            self::assertSame('login.php', $visitante->abrir($pagina)->destino);
            self::assertSame(403, $leitor->abrir($pagina)->status);
        }

        $alvo = (string) $this->id('admin@exemplo.com');
        $visitante->abrir('login.php')->enviar('deletar.php', ['id' => $alvo]);
        self::assertSame('login.php', $visitante->destino);
        $leitor->abrir('index.php')->enviar('deletar.php', ['id' => $alvo]);
        self::assertSame(403, $leitor->status);
        self::assertSame((int) $alvo, $this->id('admin@exemplo.com'));
    }

    public function testAdminEditaEExcluiContas(): void
    {
        $id = $this->id('leitor@exemplo.com');
        $admin = $this->logado('admin@exemplo.com');
        self::assertStringNotContainsString('$2y$', $admin->abrir('painel.php')->corpo);

        $admin->abrir("editar.php?id={$id}")
            ->enviar("editar.php?id={$id}", ['nome' => 'Linus T', 'email' => 'linus@exemplo.com', 'senha' => '']);
        self::assertSame('painel.php', $admin->destino);
        // Senha em branco mantém a anterior.
        $this->logado('linus@exemplo.com');

        // Excluir por link (GET) ou sem token não funciona.
        self::assertSame(405, $admin->abrir("deletar.php?id={$id}")->status);
        self::assertSame(403, $admin->enviar('deletar.php', ['id' => (string) $id], comToken: false)->status);
        self::assertSame($id, $this->id('linus@exemplo.com'));

        $admin->abrir('painel.php')->enviar('deletar.php', ['id' => (string) $id]);
        self::assertSame(0, $this->id('linus@exemplo.com'));
    }

    public function testAdminNaoExcluiAPropriaConta(): void
    {
        $id = $this->id('admin@exemplo.com');
        $this->logado('admin@exemplo.com')->abrir('painel.php')->enviar('deletar.php', ['id' => (string) $id]);

        self::assertSame($id, $this->id('admin@exemplo.com'));
    }

    public function testTrocaDeSenhaDerrubaSessoesAntigas(): void
    {
        $leitor = $this->logado('leitor@exemplo.com');
        (new Usuarios(self::$pdo))->atualizar($this->id('leitor@exemplo.com'), 'Linus', 'leitor@exemplo.com', 'outra-senha-456');

        self::assertStringNotContainsString('Sair', $leitor->abrir('index.php')->corpo);
    }

    public function testComentarioUsaOAutorLogadoEEscapaHtml(): void
    {
        $leitor = $this->logado('leitor@exemplo.com')->abrir(self::ARTIGO);
        $leitor->enviar('comentar.php', [
            'artigo' => 'melhores-distribuicoes-linux',
            'texto' => '<script>alert(1)</script>',
            'usuario' => 'Ada',
        ]);
        $corpo = $this->visitante()->abrir(self::ARTIGO)->corpo;

        self::assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $corpo);
        self::assertStringNotContainsString('<script>alert(1)', $corpo);
        self::assertStringContainsString('<strong>Linus</strong>', $corpo);
    }

    public function testComentarExigeLogin(): void
    {
        $visitante = $this->visitante()->abrir('login.php');
        $visitante->enviar('comentar.php', ['artigo' => 'melhores-distribuicoes-linux', 'texto' => 'oi']);

        self::assertSame('login.php', $visitante->destino);
        self::assertSame(0, (int) self::$pdo->query('SELECT COUNT(*) FROM comentario')->fetchColumn());
    }

    public function testContatoPreservaOTextoQuandoOEnvioFalha(): void
    {
        $pessoa = $this->visitante()->abrir('contato.php');
        $pessoa->enviar('contato.php', [
            'nome' => 'Grace', 'email' => 'grace@exemplo.com', 'assunto' => 'Oi', 'mensagem' => 'Texto que não pode sumir',
        ]);

        self::assertSame(503, $pessoa->status);
        self::assertStringContainsString('Texto que não pode sumir</textarea>', $pessoa->corpo);
    }

    private function visitante(): Navegador
    {
        return new Navegador('http://' . self::ENDERECO);
    }

    private function logado(string $email): Navegador
    {
        $pessoa = $this->visitante()->abrir('login.php')->enviar('login.php', ['email' => $email, 'senha' => self::SENHA]);
        self::assertSame(303, $pessoa->status);

        return $pessoa;
    }

    private function id(string $email): int
    {
        $consulta = self::$pdo->prepare('SELECT usuario_id FROM usuario WHERE email = ?');
        $consulta->execute([$email]);

        return (int) $consulta->fetchColumn();
    }
}
