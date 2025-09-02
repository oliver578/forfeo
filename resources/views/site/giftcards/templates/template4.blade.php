<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forfait Cadeau – Split Layout</title>
<style>
    body {
        font-family: 'Helvetica', sans-serif;
        background: #f3e5f5;
        margin: 0;
        padding: 40px;
        display: flex;
        justify-content: center;
    }
    .giftcard {
        background: white;
        border-radius: 20px;
        display: flex;
        overflow: hidden;
        width: 700px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .image {
        flex: 1;
    }
    .image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .content {
        flex: 1;
        padding: 25px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .title {
        font-size: 2em;
        color: purple;
    }
    .info {
        margin-top: 10px;
        font-size: 1.1em;
        color: #333;
    }
    .message {
        margin-top: 20px;
        background: linear-gradient(135deg, #ba68c8, purple);
        color: white;
        padding: 15px;
        border-radius: 10px;
        font-style: italic;
    }
</style>
</head>
<body>
<div class="giftcard">
    <div class="image">
        <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3ODk4NjB8MHwxfHNlYXJjaHwxMHx8UmVzdGF1cmFudHN8ZW58MHx8fHwxNzU0ODMxNzkzfDA&ixlib=rb-4.1.0&q=80&w=1080" alt="Image cadeau">
    </div>
    <div class="content">
        <div class="title">🎁 Forfait Cadeau</div>
        <div class="info">
            Pour : <strong>Onésime Allaphie</strong><br>
            De : <strong>Test</strong><br>
            📧 onesime.allaphie@gmail.com<br>
            📱 +221 0771343229
        </div>
        <div class="message">
            🎉 Profitez pleinement de cette forfait cadeau et laissez-vous surprendre par des moments inoubliables !
        </div>
    </div>
</div>
</body>
</html>
