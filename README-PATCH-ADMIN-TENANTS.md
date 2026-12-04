# Patch de administração de empresas — SAC

Este patch adiciona a primeira etapa do onboarding multitenant:

- papel global `super_admin`, separado do papel de cada empresa;
- acesso administrativo concedido à conta ativa `iuri@bacuridigital.com`;
- listagem, criação, suspensão e reativação de empresas;
- vínculo de uma administradora inicial existente ou criação de conta e envio de link para definir senha.

## Aplicação no servidor

1. Faça backup do banco e dos arquivos atuais do SAC.
2. Extraia o conteúdo do ZIP sobre a raiz de `sac-laravel`, preservando os demais arquivos.
3. Confira a sintaxe PHP dos arquivos alterados:

   ```bash
   for file in \
     app/Http/Controllers/PlatformTenantController.php \
     app/Http/Middleware/EnsurePlatformAdmin.php \
     app/Models/User.php \
     bootstrap/app.php \
     database/migrations/2026_11_28_000001_add_platform_admin_role_to_users.php \
     routes/web.php; do
     php -l "$file" || exit 1
   done
   ```

4. Execute:

   ```bash
   cd "$HOME/sac-laravel" || exit
   php artisan migrate --force
   php artisan optimize:clear
   php artisan route:list --path=plataforma/empresas
   ```

5. Entre com `iuri@bacuridigital.com` e acesse `/plataforma/empresas`.

O patch não altera nem remove tenants existentes. O papel global é atribuído somente pela migração à conta indicada. Administradores de empresas continuam com acesso restrito aos próprios tenants.

## Observação sobre e-mail

Se uma nova conta de administradora for criada, o SAC tentará enviar um link de redefinição de senha usando a configuração de e-mail existente. Se o envio falhar, a conta e o tenant permanecem criados; a pessoa poderá usar “Esqueci minha senha” na tela de entrada depois que o e-mail estiver configurado.
