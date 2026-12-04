# Patch de equipe e perfil da empresa — SAC

Este patch parte da instalação que já recebeu `SAC-Patch-Admin-Tenants.zip`.

## Incluído

- Cadastro de membro por tenant sem definir uma senha manualmente.
- Vinculação de conta global existente a outra empresa.
- Criação de uma conta global para novo membro e envio de link de senha em português.
- Perfil da empresa com nome, cidade, contatos e fuso horário.
- Uso do fuso do tenant nas datas do painel, visitas, prazos do Legaliza e histórico exibido.
- Preservação do papel global `super_admin` e da notificação de redefinição de senha em português.

O perfil não altera a marca gráfica nem o catálogo público. Não há migração de banco nesta etapa; os dados de contato usam a coluna `tenants.settings` existente.

## Aplicação no cPanel

1. Faça backup dos arquivos atuais do SAC.
2. Envie o ZIP para `$HOME` e extraia sobre `$HOME/sac-laravel`, preservando os demais arquivos.
3. Confira a sintaxe dos arquivos PHP alterados:

   ```bash
   for file in \
     app/Http/Controllers/Workspace.php \
     app/Http/Controllers/TenantProfileController.php \
     app/Http/Middleware/ResolveTenant.php \
     app/Legaliza/Workflow.php \
     app/Models/User.php \
     app/Notifications/ResetPasswordNotification.php \
     app/Tenancy/CurrentTenant.php \
     routes/web.php; do
     php -l "$file" || exit 1
   done
   ```

4. Limpe os caches e confira as rotas:

   ```bash
   cd "$HOME/sac-laravel" || exit
   php artisan optimize:clear
   php artisan route:list --path=empresa/perfil
   ```

5. No tenant, abra `/empresa/perfil`. A gestão de equipe continua em `/painel/users`.

Novos membros recebem um link para definir a senha. O envio usa o SMTP já configurado no SAC. Ao vincular uma conta existente, nome, e-mail e senha são preservados. Na edição de um membro, mudanças de nome ou e-mail atualizam a identidade global usada em todos os tenants.
