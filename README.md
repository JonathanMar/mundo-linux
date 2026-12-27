# Mundo Linux

Site em PHP e MySQL que ajuda quem usa Windows a dar os primeiros passos no Linux. Tem artigos, comentários, cadastro de usuários, formulário de contato e painel administrativo.

![Página inicial do Mundo Linux](docs/img/inicio.png)

Nasceu em 2021 como meu Projeto Integrador no IFSULDEMINAS, Campus Muzambinho ([proposta original em PDF](docs/projeto-integrador-2021.pdf)). Em 2026 voltei a ele para revisar o código, corrigir as falhas de segurança e acrescentar testes.

## O que mudou na revisão

| Em 2021 | Agora |
| --- | --- |
| Editar e excluir usuários não exigia login | Login e papel de administrador verificados em cada página |
| SQL montado com texto vindo da URL | PDO com consultas preparadas |
| Senhas em MD5, exibidas no painel | `password_hash`, e nenhum hash sai do banco para a tela |
| Comentários aceitavam HTML e o autor vinha do formulário | Saída escapada, e o autor é quem está logado |
| Exclusão por link, sem proteção contra CSRF | Só por POST, com token |
| Senhas de banco e e-mail no código | Configuração por variáveis de ambiente |
| Caminhos com `\`: o menu não carregava em servidores Linux | Funciona em Linux, com Docker e CI |
| Contato quebrado, sem a biblioteca de e-mail | PHPMailer instalado pelo Composer |
| Banco sem script de criação completo | [`database/schema.sql`](database/schema.sql) |

O login também ganhou limite de tentativas, e as páginas enviam uma Content Security Policy restritiva.

## Como rodar

Com [Docker](https://docs.docker.com/get-docker/):

```bash
git clone https://github.com/JonathanMar/projetos-integradores.git
cd projetos-integradores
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
