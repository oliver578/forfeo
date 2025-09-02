<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forfait Cadeau #46</title>
<style>
    body {
        font-family: 'Helvetica', sans-serif;
        background: linear-gradient(135deg, #f3e5f5, #ede7f6);
        margin: 0;
        padding: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .giftcard {
        width: 650px;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        border: 3px solid purple;
        position: relative;
    }

    /* Bandeau décoratif */
    .giftcard::before {
        content: "";
        position: absolute;
        top: 0;
        left: -30%;
        width: 200%;
        height: 300px;
        background: linear-gradient(45deg, purple, #9c27b0);
        transform: rotate(-5deg);
        z-index: 0;
    }

    /* HEADER avec image */
    .header {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 30px 20px 0;
    }
    .header img {
        max-width: 100%;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    /* TITRE */
    .title {
        text-align: center;
        color: purple;
        font-size: 2em;
        margin: 20px 0 10px;
        font-weight: bold;
    }

    /* INFO DESTINATAIRE */
    .info {
        text-align: center;
        font-size: 1.1em;
        color: #555;
        line-height: 1.6;
    }
    .info strong {
        color: purple;
    }

    /* MESSAGE */
    .message {
        margin: 25px auto;
        max-width: 80%;
        padding: 18px 25px;
        background: linear-gradient(135deg, #ba68c8, purple);
        color: white;
        border-radius: 12px;
        font-style: italic;
        font-size: 1.05em;
        box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }

    /* FOOTER */
    .footer {
        text-align: center;
        padding: 15px;
        background-color: #f5f5f5;
        border-top: 1px solid #ddd;
        font-size: 0.9em;
        color: #777;
    }
    .giftcard-id {
        font-size: 0.8em;
        margin-top: 5px;
    }
</style>
</head>
<body>

<div class="giftcard">
    <!-- HEADER -->
    <div class="header">
        <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3ODk4NjB8MHwxfHNlYXJjaHwxMHx8UmVzdGF1cmFudHN8ZW58MHx8fHwxNzU0ODMxNzkzfDA&ixlib=rb-4.1.0&q=80&w=1080" 
             alt="Image cadeau">
    </div>

    <!-- TITRE -->
    <div class="title">🎁 Forfait Cadeau</div>

    <!-- INFOS -->
    <div class="info">
        Pour : <strong>Onésime Allaphie</strong><br>
        De : <strong>Test</strong><br>
        📧 <a href="mailto:onesime.allaphie@gmail.com">onesime.allaphie@gmail.com</a><br>
        📱 +221 0771343229
    </div>

    <!-- MESSAGE -->
    <div class="message">
        🎉 Profitez pleinement de cette forfait cadeau et laissez-vous surprendre par des moments inoubliables !
    </div>

    <!-- FOOTER -->
    <div class="footer">
        Merci pour votre confiance 💜
        <div class="giftcard-id">Giftcard ID : 46</div>
    </div>
</div>

</body>
</html>
