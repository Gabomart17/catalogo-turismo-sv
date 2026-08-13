<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Catálogo Turístico de El Salvador</title>
    <style>
        :root {
            /* "Variables CSS": definimos colores una sola vez acá,
                y los reusamos abajo con var(--nombre). Si mañana querés
               cambiar la paleta completa, solo tocás estas 4 líneas. */
            --azul-oscuro: #0b3d5c;
            --azul: #2980b9;
            --verde: #16a085;
            --arena: #f5efe6;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            /* Degradado de fondo, de azul oscuro a azul más claro */
            background: linear-gradient(180deg, var(--azul-oscuro) 0%, var(--azul) 220px, var(--arena) 220px);
            min-height: 100vh;
        }

        header {
            text-align: center;
            padding: 40px 20px 30px;
            color: white;
        }

        header h1 {
            margin: 0;
            font-size: 2.2em;
        }

        header p {
            opacity: 0.85;
            margin-top: 8px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px 50px;
        }

        .card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            /* transition hace que los cambios de "transform" se animen suave,
               en vez de saltar de golpe */
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-6px);
        }

        .card .franja {
            height: 8px;
            background: var(--verde);
        }

        .card .contenido {
            padding: 18px 20px;
        }

        .card h2 {
            margin: 0 0 6px;
            color: var(--azul-oscuro);
            font-size: 1.3em;
        }

        .card .categoria {
            display: inline-block;
            background: #e8f6f3;
            color: var(--verde);
            font-size: 0.8em;
            font-weight: bold;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 10px;
        }

        .card .precio {
            font-weight: bold;
            color: var(--azul);
        }

        .card a {
            display: inline-block;
            margin-top: 14px;
            color: white;
            background: var(--azul-oscuro);
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9em;
        }

        .card a:hover {
            background: var(--verde);
        }
    </style>
</head>

<body>
    <nav style="background: var(--azul-oscuro); padding: 14px 20px; text-align: center;">
        <a href="/lugares" style="color: white; margin: 0 15px; text-decoration: none; font-weight: bold;">🏝️ Catálogo</a>
        <a href="/contacto" style="color: white; margin: 0 15px; text-decoration: none; font-weight: bold;">📩 Contacto</a>
    </nav>
    <header>
        <h1>🚤Lugares Turísticos de El Salvador</h1>
        <p>Descubre los destinos más lindos del país</p>
    </header>

    <div class="grid">
        @foreach ($lugares as $lugar)
        <div class="card">
            <div class="franja"></div>
            <div class="contenido">
                <span class="categoria">{{ $lugar['categoria'] }}</span>
                <h2>{{ $lugar['titulo'] }}</h2>
                <p>📍 {{ $lugar['departamento'] }}</p>
                <p class="precio">{{ $lugar['precio'] }}</p>
                <a href="/lugares/{{ $lugar['id'] }}">Ver detalle →</a>
            </div>
        </div>
        @endforeach
    </div>
</body>

</html>