# SAC - Ambiente demonstrativo V8

## Apresentacao

O SAC oferece uma demonstracao interativa de gestao
imobiliaria e regularizacao fundiaria, com dados
ficticios e acesso somente para consulta.

- Demonstracao: https://sac.bacuridigital.com/entrar
- Apresentacao: https://sac.bacuridigital.com/apresentacao.html
- Catalogo: https://bacuridigital.com/

## Funcionalidades

- Dashboard gerencial.
- CRM imobiliario e funil comercial.
- Cadastro e consulta de imoveis.
- Clientes, captacoes, visitas e propostas.
- Legaliza: regularizacao individual de imoveis.
- Regulariza: REURB-S e nucleos urbanos.
- Processos, tarefas e documentos.
- Segregacao de dados por empresa.

## Ambiente tecnico

- Laravel 12.
- PHP 8.4.
- MySQL em producao.
- SQLite em memoria para os testes isolados.
- Armazenamento privado de documentos.

A instalacao requer as dependencias do Composer,
configuracao do ambiente Laravel, chave da aplicacao,
banco de dados e servidor web apontado para public/.

Nunca publique arquivos .env, credenciais, backups
ou documentos privados.

## Configuracao da demonstracao

A demonstracao exige uma empresa exclusiva com:

- Slug sac-demo.
- Status active.
- Configuracao JSON sac_demo igual a true.

A identidade demonstrativa deve possuir:

- E-mail demo@sac.example.
- Conta ativa.
- Senha aleatoria forte, nao divulgada.
- Nenhuma permissao de administrador global.
- Um unico vinculo ativo com a empresa demonstrativa.
- Perfil administrativo nesse vinculo.

O provisionamento deve ser realizado por um
administrador autorizado, em ambiente controlado.

Nao reutilize empresas ou contas de clientes reais.

## Protecoes

- Login automatico sem divulgacao de senha.
- Popup informativo para operacoes de escrita.
- Bloqueio de escrita no servidor.
- Bloqueio de recuperacao da senha demonstrativa.
- Bloqueio de administracao global e troca de empresa.
- Restricao de exportacoes.
- Isolamento de documentos por tenant.
- Limite de dez solicitacoes de login por minuto.
- Respostas demonstrativas sem cache.

O popup e uma protecao de interface.
A seguranca efetiva depende do middleware no servidor.

## Massa demonstrativa implantada

| Entidade | Quantidade |
|---|---:|
| Clientes ficticios | 30 |
| Imoveis | 40 |
| Oportunidades | 30 |
| Captacoes | 20 |
| Visitas | 20 |
| Propostas | 15 |
| Processos individuais | 15 |
| Tarefas | 45 |
| Documentos | 55 |
| Nucleos REURB | 1 |
| Registros REURB | 21 |
| Anexos REURB | 16 |

Esses numeros descrevem a massa implantada na
demonstracao oficial. Nao constituem um seeder
automatico distribuido neste repositorio.

## Validacao

| Verificacao | Resultado |
|---|---|
| Regressao HTTP isolada | 32/32 |
| Documentos e isolamento | 19/19 |
| Login e rate limit | 21/21 |
| Total HTTP e funcional | 72/72 |
| Templates Blade | 21/21 |
| Cobertura das rotas web | 43/43 |
| Responsividade comercial | 3/3 |
| Ampliacao das imagens | 6/6 |
| Gitleaks no commit funcional | Zero deteccoes |
| WebP sem EXIF ou XMP | 7/7 |

Commit funcional homologado:
962d25006fb32faa1a9905fb6a9908b7add1e757

## Limitacoes e manutencao

Os testes isolados nao substituem integralmente
testes de integracao com MySQL em producao.

Os scripts utilizados na homologacao nao fazem
parte desta entrega publica.

A massa demonstrativa requer provisionamento
administrativo separado.

A auditoria de segredos e metadados nao garante
ausencia absoluta de informacoes sensiveis.

O ambiente demonstrativo nao deve receber dados
pessoais ou documentos de clientes reais.

Revisar periodicamente dependencias, middleware,
isolamento entre empresas e controles de acesso.

## Direitos autorais

Consultar COPYRIGHT.md e README.md.

A visibilidade publica do repositorio nao implica
renuncia aos direitos autorais.
