# SAC · Gestão Imobiliária Multitenant

[Arquitetura e ambiente de homologação](docs/ARQUITETURA.md)

SAC é o nome do sistema. Este repositório contém uma implementação inicial multitenant baseada no ASC Gestão Imobiliária, Regulariza e Legaliza. Cada imobiliária usa uma base exclusiva do SAC, compartilhada entre empresas por `tenant_id`; a instalação ASC atual e seu banco não são alterados.

[Acessar o painel do SAC](https://sac.bacuridigital.com/) · O acesso exige uma conta cadastrada.

## Capturas de tela

| Painel SAC | Vitrine pública de imóveis |
|---|---|
| ![Painel SAC](docs/screenshots/painel-sac.png) | ![Catálogo público SAC](docs/screenshots/catalogo-sac.png) |

As capturas mostram o painel e o catálogo público com imóveis de demonstração.

### Galeria de homologação — 19/12/2026

Capturas reais do navegador em banco MariaDB descartável, com imóveis, pessoas, oportunidades e processos fictícios. O SAC aparece com a empresa-piloto ASC ativa. [Execução aprovada](https://github.com/domgaga79/sac-gestao-imobiliaria/actions/runs/50489231104) · [Reproduzir capturas via GitHub Actions](https://github.com/domgaga79/sac-gestao-imobiliaria/actions/workflows/gallery.yml).

| Visão geral | Imóveis |
|---|---|
| ![Painel e funil comercial](docs/screenshots/dashboard.jpg) | ![Carteira de imóveis](docs/screenshots/imoveis.jpg) |

| CRM e oportunidades | Captações |
|---|---|
| ![Oportunidades](docs/screenshots/crm.jpg) | ![Captações](docs/screenshots/captacoes.jpg) |

| Regulariza | Legaliza |
|---|---|
| ![Atendimentos de regularização](docs/screenshots/regulariza.jpg) | ![Processos Legaliza](docs/screenshots/legaliza.jpg) |

**Legaliza — nove etapas do processo e documentação**

![Etapas do Legaliza em um núcleo fictício](docs/screenshots/legaliza-etapas.jpg)

As imagens não são capturas de uma base de produção.

## Estado desta entrega

A primeira etapa técnica entrega o banco e o contexto por empresa, associação de usuários a uma ou mais empresas, seletor de empresa, escopo tenant para CRM/Regulariza/Legaliza, catálogo público por slug, caminhos privados de anexos por tenant e comandos iniciais para criar empresa e importar os dados relacionais ASC. A interface de faturamento, administração global da plataforma, convites por e-mail, personalização da marca por empresa e resolução por subdomínio ainda ficam para etapas seguintes.

Trate como versão de homologação. Execute a suíte de isolamento em MariaDB antes de receber dados reais e faça o primeiro deploy em domínio de teste. A configuração de produção exige segredos próprios; não reutilize o `.env`, a `APP_KEY` ou credenciais do ASC.

## Requisitos

- PHP 8.2 ou superior e extensões Laravel usuais, incluindo PDO MySQL, Fileinfo e Mbstring.
- MariaDB/MySQL InnoDB; o workflow de CI roda no MariaDB 10.11.
- HTTPS, armazenamento privado fora da raiz pública, e permissão de escrita em `storage/` e `bootstrap/cache/`.
- Composer para instalação pelo código-fonte. O ZIP de cPanel gerado pelo script inclui `vendor/` da cópia local.

## Instalação inicial em homologação

1. Crie uma instalação e um banco de dados novos para `sac.bacuridigital.com`. Configure o DocumentRoot para `public/`. Mantenha o banco e a instalação ASC separados.
2. Copie `.env.example` para `.env` e preencha `APP_URL`, `APP_KEY`, `DB_*` e os dados SMTP próprios do SAC. Mantenha `APP_DEBUG=false` e restrinja a leitura de `.env`.
3. Com Composer, instale as dependências; no ZIP pronto, `vendor/` já estará incluído. Execute:

   ```sh
   php artisan key:generate
   php artisan migrate --force
   php artisan asc:admin admin@seudominio.com.br --name="Administrador SAC"
   php artisan optimize
   ```

   A senha inicial é solicitada sem eco no terminal. O tenant-piloto `asc` é criado pela migration.
4. Acesse `/entrar`, confira login, recuperação de senha, menus e operações em dados fictícios. Configure SMTP e valide o recebimento de e-mail antes de habilitar uso real.

## Criar uma imobiliária

O onboarding inicial é feito pelo terminal da aplicação, por um administrador com acesso ao banco SAC:

```sh
php artisan sac:tenant imobiliaria-exemplo "Imobiliária Exemplo" admin@exemplo.com.br
```

Se o e-mail já corresponder a uma conta SAC, essa identidade global será associada à nova empresa. Caso contrário, o comando solicita uma senha inicial. Depois do login, usuários vinculados a mais de uma empresa podem escolher a empresa ativa em `/empresas`.

As operações e consultas de CRM, Regulariza e Legaliza usam o tenant ativo resolvido a partir de uma associação válida na sessão. A rota pública do catálogo é `/catalogo/{slug}` e retorna apenas imóveis publicados e disponíveis dessa empresa.

## Importação relacional ASC

A importação deve ser testada primeiro com cópias protegidas dos bancos. Crie a instalação SAC e execute suas migrations na base nova. Em seguida, forneça ao comando um usuário de banco ASC somente leitura. A senha é solicitada no prompt; não a passe como argumento nem coloque no repositório.

```sh
php artisan sac:import-asc HOST_DO_BANCO DATABASE_ASC USUARIO_SOMENTE_LEITURA --port=3306
```

O comando exige o tenant piloto `asc` vazio, pede confirmação, lê a origem sem alterar tabelas e grava dados relacionais no banco SAC dentro de transação. Ele transfere as linhas de banco, **não os binários de anexos**. Antes de habilitar o SAC com os dados migrados, copie `storage/app/private` da origem para o armazenamento privado SAC e adapte os caminhos dos anexos para `tenants/{tenant_id}/...`; não exponha arquivos privados no DocumentRoot. Compare contagens, vínculos, usuários, processos e amostras de download na homologação.

Não rode a importação sobre uma base SAC usada. O comando foi planejado para uma instância recém-migrada, sem membros/dados no tenant `asc`.

## Testes automatizados

A suíte HTTP utiliza banco MariaDB de teste vazio e descartável. Ela cobre login e recuperação, CRM e anexos privados, permissões, catálogo e tentativas de acesso/vínculo entre dois tenants. O workflow do GitHub Actions prepara MariaDB 10.11, executa `tests/run-smoke.sh` e monta o ZIP.

Para rodar localmente, configure um banco de teste separado em variáveis de ambiente (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) e rode:

```sh
ASC_SMOKE_DB_CONNECTION=mysql bash tests/run-smoke.sh
```

**Nunca aponte o script para produção:** ele migra o banco indicado e insere dados de teste.

## Criar o pacote cPanel

Com dependências instaladas, rode:

```sh
bash package.sh
```

A saída é `dist/SAC-Multitenant-cPanel.zip`. O pacote preserva o `.env.example`, migrations, testes, aplicação e dependências; não inclui `.env`, banco SQLite local, logs nem arquivos privados de armazenamento.

## Limites conhecidos e próximos itens

- Ainda não existe painel de administração global da plataforma; a criação de empresas é por Artisan.
- Não há cobrança, limites de plano, convite por e-mail, personalização visual por tenant ou host/subdomínio individual nesta etapa.
- O importador relacional não copia anexos binários e deve ser acompanhado por migração protegida de `storage/app/private`.
- Homologar backup/restauração, concorrência no MariaDB real, limites de upload, SMTP, SSL e recuperação de sessão antes da produção.


<!-- BACURI-COPYRIGHT-BEGIN -->

## Direitos autorais e licenciamento

**Copyright (c) 2026 Bacuri Digital - Iuri Abreu Garcia.**

Todos os direitos reservados sobre o codigo
proprietario de titularidade de seus autores.

O uso comercial do codigo proprietario depende
de autorizacao expressa ou licenciamento.

Consulte [Direitos autorais](COPYRIGHT.md).

Licencas de terceiros e direitos anteriormente
concedidos permanecem respeitados.

**Contratacao e demonstracoes:**
https://bacuridigital.com

<!-- BACURI-COPYRIGHT-END -->
