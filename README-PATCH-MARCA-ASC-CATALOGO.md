# Marca padrão da ASC na vitrine

Este ajuste usa `public/asc-marca.svg` automaticamente na vitrine pública da ASC quando não há URL de logotipo salva no perfil. Outros tenants sem URL configurada continuam exibindo a inicial do nome.

## Aplicação

1. Envie o ZIP para `$HOME` no cPanel.
2. Faça backup dos dois arquivos abaixo e extraia o ZIP sobre `$HOME/sac-laravel`.
3. Rode:

   ```bash
   cd "$HOME/sac-laravel" || exit
   php -l app/Http/Controllers/Workspace.php
   php artisan optimize:clear
   ```

Não há alteração de banco nem migração.
