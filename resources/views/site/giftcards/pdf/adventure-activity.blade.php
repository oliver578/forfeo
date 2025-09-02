
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>forfait cadeau Aventure</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #FF6B35 0%, #004E89 100%);
            color: white;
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
        .background-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(255,255,255,0.1) 2px, transparent 2px),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 2px, transparent 2px);
            background-size: 60px 60px;
            opacity: 0.6;
        }
        .adventure-icons {
            position: absolute;
            font-size: 80px;
            opacity: 0.1;
            color: white;
        }
        .icon-1 { top: 10%; left: 10%; }
        .icon-2 { top: 20%; right: 15%; }
        .icon-3 { bottom: 20%; left: 15%; }
        .icon-4 { bottom: 10%; right: 10%; }
        .header {
            text-align: center;
            margin-bottom: 30px;
            z-index: 10;
            position: relative;
        }
        .header h1 {
            font-size: 48px;
            font-weight: bold;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            letter-spacing: 2px;
        }
        .header p {
            font-size: 18px;
            margin: 10px 0 0 0;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .main-content {
            text-align: center;
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            padding: 40px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.2);
            max-width: 600px;
            z-index: 10;
            position: relative;
        }
        .amount {
            font-size: 64px;
            font-weight: bold;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            color: #FFD700;
        }
        .names {
            font-size: 20px;
            margin: 25px 0;
            line-height: 1.6;
        }
        .names strong {
            color: #FFD700;
        }
        .message {
            font-size: 16px;
            line-height: 1.6;
            margin: 25px 0;
            padding: 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            font-style: italic;
            border-left: 4px solid #FFD700;
        }
        .footer {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            font-size: 14px;
            opacity: 0.8;
            z-index: 10;
        }
        .code {
            font-family: 'Courier New', monospace;
            background: rgba(255,255,255,0.2);
            padding: 5px 10px;
            border-radius: 5px;
            margin-top: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="card-container">
        <div class="background-pattern"></div>
        
        <!-- Adventure Icons -->
        <div class="adventure-icons icon-1">⛰️</div>
        <div class="adventure-icons icon-2">🏄</div>
        <div class="adventure-icons icon-3">🚴</div>
        <div class="adventure-icons icon-4">🧗</div>
        
        <div class="header">
            <h1>forfait cadeau</h1>
            <p>Aventure & Sensations</p>
        </div>
        
        <div class="main-content">
            <div class="amount">
                {{ number_format($giftCard->amount, 0, ',', ' ') }} FCFA
            </div>
            
            <div class="names">
                <div><strong>Pour:</strong> {{ $customization['recipient_name'] }}</div>
                <div><strong>De:</strong> {{ $customization['sender_name'] }}</div>
            </div>
            
            @if(!empty($customization['message']))
            <div class="message">
                "{{ $customization['message'] }}"
            </div>
            @endif
        </div>
        
        <div class="footer">
            <div>{{ $giftCard->name }}</div>
            <div class="code">Code: #{{ strtoupper(substr(md5($order->id), 0, 10)) }}</div>
            <div>Valable selon conditions générales</div>
        </div>
    </div>
</body>
</html>