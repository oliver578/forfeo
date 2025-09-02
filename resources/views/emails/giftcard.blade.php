<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Forfait Cadeau</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .content { background: #f9f9f9; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎁 Vous avez reçu une forfait cadeau !</h1>
        </div>
        
        <div class="content">
            <p>Bonjour <strong>{{ $data['recipient_name'] }}</strong>,</p>
            
            <p>Vous avez reçu une forfait cadeau de la part de <strong>{{ $data['sender_name'] }}</strong>.</p>
            
            <blockquote style="font-style: italic; border-left: 4px solid {{ $data['color_theme'] }}; padding-left: 15px; margin: 20px 0;">
                "{{ $data['message'] }}"
            </blockquote>
            
            <p>Votre forfait cadeau est en pièce jointe de cet email.</p>
            
            <p>Cordialement,<br>L'équipe</p>
        </div>
    </div>
</body>
</html>