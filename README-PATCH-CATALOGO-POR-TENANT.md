# Catálogo público por tenant — SAC

Este patch parte do SAC que já recebeu os patches de administração, equipe e perfil da empresa.

## Incluído

- Página pública `/catalogo/{slug}/pagina` com nome de exibição, logotipo HTTPS opcional e contatos configurados no perfil.
- Cartões de imóveis com referência, título, bairro, cidade, finalidade, preço e área.
- Paginação de 12 imóveis.
- A página exibe somente imóveis do tenant ativo, publicados e disponíveis para venda ou locação.
- O endpoint JSON existente `/catalogo/{slug}` permanece disponível e sem mudança.

O catálogo não expõe endereço completo, anexos privados ou cadastros internos. O logotipo é informado por URL HTTPS pública; o patch não faz upload de imagens.

## Aplicação no cPanel

1. Faça backup dos arquivos atuais do SAC.
2. Envie o ZIP para `$HOME` e extraia sobre `$HOME/sac-laravel`.
3. Confira a sintaxe:

   ```bash
   cd "$HOME/sac-laravel" || exit
   php -l app/Http/Controllers/Workspace.php
   php -l app/Http/Controllers/TenantProfileController.php
   php -l routes/web.php
   ```

4. Limpe o cache e confira a rota:

   ```bash
   php artisan optimize:clear
   php artisan route:list --path=catalogo
   ```

5. Para pré-visualizar uma empresa, acesse `/catalogo/asc/pagina` ou `/catalogo/bacuri/pagina`.

Não há migração de banco nesta etapa. A marca e os contatos usam o campo `tenants.settings` existente.
