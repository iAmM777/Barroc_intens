<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }} — Barroc Intens</title>
    <style>
        body { display: grid; min-height: 100vh; place-items: center; margin: 0; background: #f3f4f6; color: #242424; font-family: Arial, sans-serif; }
        main { width: min(100% - 32px, 600px); padding: 32px; border-top: 4px solid #d2a52c; background: white; }
        h1 { margin-top: 0; text-transform: uppercase; }
    </style>
</head>
<body>
    <main>
        <h1>{{ $heading }}</h1>
        <p>{{ $message }}</p>
        <p><strong>Referentie:</strong> {{ $reference }}</p>
    </main>
</body>
</html>
