# Como contribuir

Correções, novos artigos, melhorias de interface, segurança e documentação são bem-vindos.

Ao participar, você concorda com o [Código de Conduta](CODE_OF_CONDUCT.md). Encontrou uma falha de segurança?
Não abra issue pública: siga o [SECURITY.md](SECURITY.md).

## Ambiente de desenvolvimento

Com [Docker](https://docs.docker.com/get-docker/):

```bash
git clone https://github.com/JonathanMar/mundo-linux.git
cd mundo-linux
cp .env.example .env
docker compose up --build        # site http://localhost:8080, Mailpit http://localhost:8025
docker compose exec app php bin/criar-admin.php "Seu Nome" voce@exemplo.com
```

Sem Docker: PHP 8.2+ (`mbstring`, `pdo_mysql`), Composer e MySQL/MariaDB. Veja o [README](README.md#como-rodar).

## Testes

```bash
export DB_HOST=127.0.0.1 DB_USER=mundo_linux DB_PASSWORD=sua-senha
composer testar       # sobe o site e percorre os fluxos por HTTP (inclui SQLi, XSS e CSRF)
composer analisar     # PHPStan
```

Os testes usam o banco `mundo_linux_teste`, **apagado a cada execução**. A CI roda os dois em PHP 8.2, 8.3 e 8.4.

## Publicar um artigo

Crie `templates/artigos/<slug>.php` e marque-o como publicado em [`src/Artigos.php`](src/Artigos.php).

## Branches e commits

- Crie uma branch a partir da `main`: `fix/...`, `feat/...` ou `docs/...`.
- Mensagens no padrão [Conventional Commits](https://www.conventionalcommits.org/pt-br/), em português.
- Um pull request por assunto.
