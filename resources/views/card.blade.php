<!DOCTYPE html>
<html>
<head>
    <title>Valentine Card</title>
</head>
<body style="text-align:center; margin-top:100px;">

    <h1>💖 For {{ $card->receiver_name }} 💖</h1>

    <p>From: {{ $card->sender_name }}</p>

    <h2>{{ $card->message }}</h2>

    @if($card->location)
        <p>📍 {{ $card->location }}</p>
    @endif

    <p>Theme: {{ $card->theme }}</p>

</body>
</html>
