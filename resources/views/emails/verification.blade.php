<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code de vérification</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #E53935, #FF7043);
            padding: 40px;
            text-align: center;
        }
        .email-logo {
            width: 80px;
            height: 80px;
            background: #FFD54F;
            border-radius: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #E53935;
            margin-bottom: 20px;
        }
        .email-title {
            color: #ffffff;
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }
        .email-body {
            padding: 40px;
        }
        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        .message {
            font-size: 15px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        .code-container {
            background: #f8f9fa;
            border: 3px dashed #E53935;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
        }
        .code-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .verification-code {
            font-size: 48px;
            font-weight: bold;
            color: #E53935;
            letter-spacing: 8px;
            margin: 10px 0;
        }
        .code-validity {
            font-size: 13px;
            color: #999;
            margin-top: 10px;
        }
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .warning p {
            margin: 0;
            font-size: 14px;
            color: #856404;
        }
        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #eee;
        }
        .footer-text {
            font-size: 13px;
            color: #999;
            margin: 5px 0;
        }
        .footer-logo {
            font-size: 16px;
            font-weight: bold;
            color: #E53935;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <div class="email-logo">📚</div>
            <h1 class="email-title">ISIMG QRBooks</h1>
        </div>

        <!-- Body -->
        <div class="email-body">
            <p class="greeting">Bonjour {{ $name }},</p>
            
            <p class="message">
                Merci de vous être inscrit sur <strong>ISIMG QRBooks</strong> ! 
                Pour activer votre compte et commencer à profiter de notre bibliothèque universitaire intelligente, 
                veuillez utiliser le code de vérification ci-dessous :
            </p>

            <div class="code-container">
                <div class="code-label">Votre code de vérification</div>
                <div class="verification-code">{{ $code }}</div>
                <div class="code-validity">⏱️ Ce code est valable pendant 15 minutes</div>
            </div>

            <p class="message">
                Saisissez ce code sur la page de vérification pour compléter votre inscription.
            </p>

            <div class="warning">
                <p>
                    <strong>⚠️ Important :</strong> Si vous n'avez pas créé de compte sur ISIMG QRBooks, 
                    veuillez ignorer cet email. Votre adresse email ne sera pas utilisée sans votre consentement.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p class="footer-text">Cet email a été envoyé par</p>
            <p class="footer-logo">ISIMG QRBooks</p>
            <p class="footer-text">Institut Supérieur d'Informatique et de Multimédia de Gabès</p>
            <p class="footer-text" style="margin-top: 15px;">© 2024 ISIMG - Tous droits réservés</p>
        </div>
    </div>
</body>
</html>