<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mensaje enviado</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
            text-align: center;
        }

        .contenedor {
            max-width: 500px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="contenedor">
        <h1>✅ ¡Gracias, {{ $nombre }}!</h1>
        <p>Recibimos tu mensaje y te contactaremos pronto a <strong>{{ $email }}</strong>.</p>
        <p><em>"{{ $mensaje }}"</em></p>
        <a href="/lugares">← Volver al catálogo</a>
    </div>
</body>

</html>