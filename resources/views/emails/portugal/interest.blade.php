<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo interessado em Imóvel</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding: 20px 0;">
                <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; background-color: #ffffff; border: 1px solid #dddddd;">
                    
                    <tr>
                        <td align="center" style="padding: 40px 0 30px 0;">
                            <img src="{{ asset('assets/img/mirantte_logo@2x.png') }}" alt="Mirantte Logo" width="180" style="display: block;" />
                        </td>
                    </tr>
                    
                    <tr>
                        <td style="padding: 0 30px 40px 30px;">
                            
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="font-size: 20px; font-weight: bold; color: #333333;">
                                        Novo interessado(a) em um imóvel de Portugal 🇵🇹
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding: 30px 0; font-size: 16px; line-height: 1.6; color: #555555;">
                                        <strong>Nome:</strong> {{ $name }}<br/>
                                        <strong>E-mail:</strong> {{ $email }}<br/>
                                        <strong>Telefone:</strong> {{ $phone }}
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <p style="font-size: 16px; color: #333333; margin: 0 0 10px 0;"><strong>Imóvel solicitado:</strong></p>
                                        <a href="{{ $url }}" target="_blank" style="color: #c72525; text-decoration: none; word-break: break-all;">
                                            {{ $url }}
                                        </a>
                                    </td>
                                </tr>

                            </table>

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>
</html>