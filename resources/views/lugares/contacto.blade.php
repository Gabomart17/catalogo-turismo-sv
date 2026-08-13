<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Contacto — Catálogo Turístico</title>
    <style>
        :root {
            --azul-oscuro: #0b3d5c;
            --azul: #2980b9;
            --verde: #16a085;
            --arena: #f5efe6;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(180deg, var(--azul-oscuro), var(--azul));
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contenedor {
            max-width: 460px;
            width: 100%;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        }

        h1 {
            color: var(--azul-oscuro);
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #555;
            font-size: 0.9em;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            box-sizing: border-box;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--verde);
        }

        button {
            margin-top: 22px;
            width: 100%;
            padding: 12px;
            background: var(--verde);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            cursor: pointer;
        }

        button:hover {
            background: var(--azul-oscuro);
        }
    </style>
</head>

<body style="display: block;">
    <nav style="background: var(--azul-oscuro); padding: 14px 20px; text-align: center;">
        <a href="/lugares" style="color: white; margin: 0 15px; text-decoration: none; font-weight: bold;">🏝️ Catálogo</a>
        <a href="/contacto" style="color: white; margin: 0 15px; text-decoration: none; font-weight: bold;">📩 Contacto</a>
    </nav>

    <div style="min-height: calc(100vh - 50px); display: flex; align-items: center; justify-content: center;">
        <div class="contenedor">
            <h1>📩 Solicitar más información</h1>
            <form action="/contacto" method="POST">
                @csrf

                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" required>

                <label for="email">Correo</label>
                <input type="email" name="email" id="email" required>

                <label for="mensaje">Mensaje</label>
                <textarea name="mensaje" id="mensaje" rows="4" required></textarea>

                <button type="submit">Enviar</button>
            </form>
        </div>
    </div>
</body>

</html>