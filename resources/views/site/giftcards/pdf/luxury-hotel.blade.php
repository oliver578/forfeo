<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>forfait cadeau Luxe Hôtelier</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Playfair Display', serif;
            background: linear-gradient(135deg, #2C3E50 0%, #D4AF37 100%);
            color: #FFFFFF;
            height: 100vh;
            position: relative;
            overflow: hidden;
        }
        .card-container {
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            padding: 40px;
            box-sizing: border-box;
        }
        .elegant-border {
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            border: 3px solid #D4AF37;
            border-radius: 15px;
            z-index: 1;
        }
        .elegant-border::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 1px solid rgba(212, 175, 55, 0.5);
            border-radius: 10px;
        }
        .luxury-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 10px,
                    rgba(212, 175, 55, 0.05) 10px,
                    rgba(212, 175, 55, 0.05) 20px
                );
            opacity: 0.3;
        }
        .crown-icon {
            position: absolute;
            top: 60px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 60px;
            color: #D4AF37;
            z-index: 5;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            z-index: 10;
            position: relative;
            margin-top: 80px;
        }
        .header h1 {
            font-size: 42px;
            font-weight: 400;
            margin: 0;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            letter-spacing: 3px;
            color: #D4AF37;
        }
        .header p {
            font-size: 18px;
            margin: 15px 0 0 0;
            opacity: 0.9;
            letter-spacing: 2px;
            font-style: italic;
        }
        .main-content {
            text-align: center;
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 50px;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(212, 175, 55, 0.3);
            max-width: 500px;
            z-index: 10;
            position: relative;
        }
        .amount {
            font-size: 56px;
            font-weight: 400;
            margin: 30px 0;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            color: #D4AF37;
            font-family: 'Playfair Display', serif;
        }
        .names {
            font-size: 22px;
            margin: 30px 0;
            line-height: 1.8;
            font-style: italic;
        }
        .names strong {
            color: #D4AF37;
            font-weight: 400;
        }
        .message {
            font-size: 16px;
            line-height: 1.8;
            margin: 30px 0;
            padding: 25px;
            background: rgba(212, 175, 55, 0.1);
            border-radius: 10px;
            font-style: italic;
            border-top: 2px solid #D4AF37;
            border-bottom: 2px solid #D4AF37;
        }
        .decorative-line {
            width: 150px;
            height: 2px;
            background: linear-gradient(to right, transparent, #D4AF37, transparent);
            margin: 20px auto;
        }
        .footer {
            position: absolute;
            bottom: 50px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            font-size: 14px;
            opacity: 0.9;
            z-index: 10;
        }
        .code {
            font-family: 'Courier New', monospace;
            background: rgba(212, 175, 55, 0.2);
            padding: 8px 15px;
            border-radius: 5px;
            margin-top: 10px;
            display: inline-block;
            border: 1px solid #D4AF37;
        }
    </style>
</head>
<body>
    <div class="card-container">
        <div class="elegant-border"></div>
        <div class="luxury-pattern"></div>
        <div class="crown-icon">👑</div>
        
        <div class="header">
            <h1>forfait cadeau</h1>
            <div class="decorative-line"></div>
            <p>Expérience Hôtelière de Luxe</p>
        </div>
        
        <div class="main-content">
            <div class="amount">
                {{ number_format($giftCard->amount, 0, ',', ' ') }} FCFA
            </div>
            
            <div class="decorative-line"></div>
            
            <div class="names">
                <div><strong>Destinataire:</strong> {{ $customization['recipient_name'] }}</div>
                <div><strong>Offert par:</strong> {{ $customization['sender_name'] }}</div>
            </div>
            
            @if(!empty($customization['message']))
            <div class="message">
                "{{ $customization['message'] }}"
            </div>
            @endif
        </div>
        
        <div class="footer">
            <div style="font-style: italic;">{{ $giftCard->name }}</div>
            <div class="code">Référence: #{{ strtoupper(substr(md5($order->id), 0, 10)) }}</div>
            <div>Conditions d'utilisation disponibles sur présentation</div>
        </div>
    </div>
</body>
</html>