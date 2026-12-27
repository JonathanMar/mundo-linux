# Mundo Linux

Site em PHP e MySQL que ajuda quem usa Windows a dar os primeiros passos no Linux. Tem artigos, comentários, cadastro de usuários, formulário de contato e painel administrativo.

![Página inicial do Mundo Linux](docs/img/inicio.png)

Nasceu em 2021 como meu Projeto Integrador no IFSULDEMINAS, Campus Muzambinho ([proposta original em PDF](docs/projeto-integrador-2021.pdf)). Em 2026 voltei a ele para modernizar o código, a interface e os testes.

## Recursos

- Artigos com comentários de usuários cadastrados
- Cadastro, login e painel administrativo com permissões por papel
- Formulário de contato com envio por SMTP
- Interface para computador e celular, sem framework
- Consultas preparadas com PDO e senhas com `password_hash`
- Proteção contra CSRF, Content Security Policy e limite de tentativas de login
- Testes automatizados, PHPStan e CI no PHP 8.2, 8.3 e 8.4

## Como rodar

Com [Docker](https://docs.docker.com/get-docker/):

```bash
git clone https://github.com/JonathanMar/mundo-linux.git
cd mundo-linux
cp .env.example .env
docker compose up --build
```

- Site: <http://localhost:8080>
- E-mails enviados pelo formulário de contato (Mailpit): <http://localhost:8025>

Crie o administrador, que não tem senha padrão:

```bash
docker compose exec app php bin/criar-admin.php "Seu Nome" voce@exemplo.com
```

<details>
<summary>Sem Docker</summary>

Você precisa de PHP 8.2 ou mais novo (com `mbstring` e `pdo_mysql`), Composer e MySQL ou MariaDB. Crie um banco e um usuário, ajuste o `.env` e rode:

```bash
composer install
mysql -u mundo_linux -p mundo_linux < database/schema.sql
php bin/criar-admin.php "Seu Nome" voce@exemplo.com
php -S localhost:8080 -t public
```

</details>

## Testes

Os testes sobem o site e percorrem os fluxos por HTTP, incluindo tentativas de acesso indevido, injeção de SQL, XSS e CSRF. Eles usam um banco separado, `mundo_linux_teste`, **que é apagado a cada execução**.

```bash
export DB_HOST=127.0.0.1 DB_USER=mundo_linux DB_PASSWORD=sua-senha
composer testar
composer analisar   # PHPStan
```

## Estrutura

```text
public/      páginas acessíveis pelo navegador, CSS e JavaScript
src/         sessão, banco, validação, e-mail e regras de acesso
templates/   HTML das páginas e textos dos artigos
database/    estrutura do banco
bin/         criação do administrador
tests/       testes automatizados
```

Para publicar um artigo, crie `templates/artigos/<slug>.php` e marque-o como publicado em [`src/Artigos.php`](src/Artigos.php).

## Mais telas

| Conteúdo | Painel |
| --- | --- |
| ![Lista de artigos](docs/img/conteudo.png) | ![Painel de usuários](docs/img/painel.png) |

![Páginas no celular](docs/img/celular.png)

## Licença

[MIT](LICENSE). Encontrou uma falha de segurança? Veja [SECURITY.md](SECURITY.md).
