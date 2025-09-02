<style>
    body {
        font-family: '{{ $font_style }}', sans-serif;
        margin: 0;
        padding: 0;
        display: inline-block;
        background: transparent;
    }

    .card {
        background: white;
        border-radius: 25px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        max-width: 600px;
        margin: 0 auto;
    }

    .header img {
        width: 100%;
        height: 240px;
        object-fit: cover;
    }

    .content {
        padding: 30px;
        text-align: center;
    }

    .title {
        font-size: 2em;
        font-weight: bold;
        color: {{ $color_theme }};
        margin-bottom: 10px;
    }

    .info {
        font-size: 1.1em;
        color: #444;
        margin-bottom: 20px;
    }

    .message {
        margin-top: 20px;
        padding: 15px;
        border-radius: 10px;
        background: {{ $color_theme }};
        color: white;
        font-style: italic;
    }

    .partner-row {
        margin-top: 25px;
        padding: 15px;
        border-top: 1px solid #eee;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        text-align: left;
    }

    .partner {
        flex: 1;
    }

    .partner strong {
        display: block;
        font-size: 1.2em;
        margin-bottom: 5px;
    }

    .qrcode {
        text-align: center;
    }

    .qrcode img {
        width: 120px;
        height: 120px;
    }

    .card-id {
        margin-top: 10px;
        font-weight: bold;
        color: #333;
        font-size: 1em;
    }
</style>

<div class="card">
    <div class="header">
        <img src="{{ $suggested_image }}" alt="Image cadeau">
    </div>
    <div class="content">
        <div class="title">🎁 Forfait Cadeau</div>

        <div class="info">
            <strong>{{ $title }}</strong>
        </div>
        <div class="info">
            <strong>{{ $recipient_name }}</strong><br>
            📧 {{ $recipient_email }}<br>
            📱 {{ $recipient_phone }}
        </div>

        <div>
            <p>De la part de <strong>{{ $sender_name }}</strong></p>
        </div>

        <div class="message">
            🎉 {{ $message }}
        </div>

        <div class="partner-row">
            <div class="qrcode">
                <img src="{{ $qrcode }}" alt="QR Code">
            </div>

            <div class="partner">
                <strong>{{ $partner->name }}</strong>
                📍 {{ $partner->address }}<br>
                📞 {{ $partner->phone }}<br>
                <img src="{{ $partner->image }}" alt="Logo" width="50" style="border-radius: 50%;">

            </div>
        </div>
        <div class="card-id">ID : {{ $giftcard_id }}</div>
    </div>
</div>
