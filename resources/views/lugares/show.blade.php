<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>{{ $lugar['titulo'] }} — Catálogo Turístico</title>
    <style>
        :root {
            --azul-oscuro: #0b3d5c;
            --azul: #2980b9;
            --verde: #16a085;
            --arena: #f5efe6;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--arena);
            margin: 0;
            padding: 40px 20px;
        }

        .contenedor {
            max-width: 650px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .encabezado {
            background: linear-gradient(120deg, var(--azul-oscuro), var(--verde));
            color: white;
            padding: 30px;
        }

        .encabezado h1 {
            margin: 0 0 8px;
        }

        .encabezado .categoria {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
        }

        .cuerpo {
            padding: 25px 30px;
        }

        .dato {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .dato strong {
            color: var(--azul-oscuro);
        }

        a.volver {
            display: inline-block;
            margin-top: 20px;
            color: var(--azul);
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <body>
        <nav style="background: var(--azul-oscuro); padding: 14px 20px; text-align: center;">
            <a href="/lugares" style="color: white; margin: 0 15px; text-decoration: none; font-weight: bold;">🏝️ Catálogo</a>
            <a href="/contacto" style="color: white; margin: 0 15px; text-decoration: none; font-weight: bold;">📩 Contacto</a>
        </nav>

        <div class="contenedor">
            ...
            <div class="contenedor">
                <div class="encabezado">
                    <span class="categoria">{{ $lugar['categoria'] }}</span>
                    <h1>{{ $lugar['titulo'] }}</h1>
                </div>
                <div class="cuerpo">
                    <p class="dato"><strong>📍 Departamento:</strong> {{ $lugar['departamento'] }}</p>
                    <p class="dato"><strong>💵 Precio:</strong> {{ $lugar['precio'] }}</p>
                    <p class="dato"><strong>📝 Descripción:</strong> {{ $lugar['descripcion'] }}</p>

                    <a href="/lugares" class="volver">← Volver al catálogo</a>
                </div>
            </div>
    </body>

</html>