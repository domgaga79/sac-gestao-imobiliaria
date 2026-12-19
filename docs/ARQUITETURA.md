# Arquitetura SAC — Gestão Imobiliária Multitenant

Aplicação Laravel para múltiplas imobiliárias, CRM, catálogo e Legaliza. O contexto da empresa orienta as operações; não se deve confundir o modelo de escopo por tenant com o banco dedicado por empresa do Rede Express.

```mermaid
flowchart LR
  U[Usuários das imobiliárias] --> R[Rotas Laravel]
  A[Administração da plataforma] --> R
  R --> T[Resolução de tenant e permissões]
  T --> C[Workspace e catálogo]
  T --> L[CRM e Legaliza]
  C --> M[Modelos Eloquent]
  L --> M
  M --> B[(Banco SAC)]
  T --> P[Administração de tenants]
```

| Componente | Responsabilidade |
|---|---|
| [ResolveTenant](../app/Http/Middleware/ResolveTenant.php) | Resolução de contexto |
| [CurrentTenant](../app/Tenancy/CurrentTenant.php) | Tenant corrente |
| [EnsurePlatformAdmin](../app/Http/Middleware/EnsurePlatformAdmin.php) | Acesso administrativo da plataforma |
| [PlatformTenantController](../app/Http/Controllers/PlatformTenantController.php) | Administração das empresas |
| [LeadDistributor](../app/Crm/LeadDistributor.php) | Distribuição de leads |
| [LegalizaController](../app/Http/Controllers/LegalizaController.php) | Regularização |
| [database](../database/) | Migrações |
| [tests](../tests/) | Verificações HTTP e de isolamento |

## Instalação e evidências

Siga [instalação inicial](../README.md), com banco MariaDB exclusivo de homologação, diretório privado Laravel, domínio apontado para public/ e APP_DEBUG=false. Utilize o comando sac:tenant documentado para criar imobiliárias fictícias. A importação ASC é opcional, com origem somente leitura e revisão prévia.

O [CI aprovado](https://github.com/domgaga79/sac-gestao-imobiliaria/actions/runs/50426965899) cobre testes HTTP, isolamento de tenants, Legaliza em MariaDB e empacotamento cPanel. As correções preservaram controles de acesso, convite/reset e limite de login.

## Limites

Não é certificação de isolamento completo. Homologue cada perfil, anexos, referências entre empresas, catálogo e administração da plataforma. Revise envio SMTP e recuperação em ambiente seguro, sem mensagens reais não autorizadas. Não publique dados pessoais, credenciais ou arquivos de produção. O pacote e os testes não representam deploy.
