<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Redefinição de senha</title>
</head>
<body style="margin:0;background:#f3f6f8;color:#233548;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f3f6f8;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background:#ffffff;border:1px solid #d9e1e8;border-radius:10px;overflow:hidden;">
                    <tr>
                        <td style="background:#10263a;padding:22px 28px;color:#ffffff;font-size:20px;font-weight:bold;">
                            SAC - Sistema Auxiliar do Corretor
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 28px 18px;">
                            <h1 style="margin:0 0 20px;color:#10263a;font-size:24px;line-height:1.3;">Redefinição de senha</h1>
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;">Olá, {{ $name }}!</p>
                            <p style="margin:0 0 22px;font-size:16px;line-height:1.6;">Recebemos uma solicitação para redefinir a senha da sua conta.</p>
                            <p style="margin:0 0 24px;">
                                <a href="{{ $url }}" style="display:inline-block;background:#10263a;border-radius:6px;color:#ffffff;text-decoration:none;font-size:16px;font-weight:bold;padding:13px 20px;">Redefinir senha</a>
                            </p>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;">Este link expirará em {{ $expireMinutes }} minutos.</p>
                            <p style="margin:0 0 22px;font-size:15px;line-height:1.6;">Se você não solicitou a redefinição, nenhuma ação é necessária.</p>
                            <p style="margin:0 0 8px;font-size:14px;line-height:1.6;">Se o botão não abrir, copie e cole este endereço no navegador:</p>
                            <p style="margin:0 0 22px;overflow-wrap:anywhere;font-size:13px;line-height:1.6;"><a href="{{ $url }}" style="color:#174c73;">{{ $url }}</a></p>
                            <p style="margin:0;font-size:15px;line-height:1.6;">Atenciosamente,<br>SAC - Sistema Auxiliar do Corretor</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="border-top:1px solid #e4e9ee;padding:16px 28px;color:#697b8c;font-size:12px;line-height:1.5;">
                            Mensagem automática. Por segurança, não compartilhe este link.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
