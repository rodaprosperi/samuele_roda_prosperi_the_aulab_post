<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { color: #333; }
        p { font-size: 14px; color: #555; }
        .info { background: #f4f4f4; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>Nuova richiesta di collaborazione</h2>
    <div class="info">
        <p><strong>Nome:</strong> {{ $data['user']->name }}</p>
        <p><strong>Email:</strong> {{ $data['user']->email }}</p>
        <p><strong>Ruolo richiesto:</strong> {{ $data['role'] }}</p>
        <p><strong>Messaggio:</strong> {{ $data['message'] }}</p>
    </div>
</body>
</html>
