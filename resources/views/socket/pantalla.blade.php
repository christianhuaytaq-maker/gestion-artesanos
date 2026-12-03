<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pantalla TV - Artesanos en Vivo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: #0F172A;
            color: white;
            font-family: 'Inter', sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            overflow: hidden;
        }
        .header {
            text-align: center;
            margin-bottom: 3rem;
        }
        .header h1 {
            font-size: 3rem;
            font-weight: 800;
            color: #FDE68A;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .kpi-container {
            display: flex;
            gap: 4rem;
            margin-bottom: 4rem;
        }
        .kpi-card {
            text-align: center;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 3rem 5rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .kpi-number {
            font-size: 7rem;
            font-weight: 900;
            background: linear-gradient(135deg, #4F46E5, #06B6D4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
        }
        .kpi-label {
            font-size: 1.5rem;
            color: #94A3B8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 1rem;
        }
        .last-artisan {
            text-align: center;
            background: rgba(251, 191, 36, 0.1);
            border: 2px solid #FBBF24;
            border-radius: 20px;
            padding: 1.5rem 3rem;
            animation: pulse 2s infinite;
            display: none; /* Se muestra cuando llega el WebSocket */
        }
        .last-artisan h2 {
            color: #FBBF24;
            font-size: 1.5rem;
            margin: 0 0 0.5rem 0;
        }
        .last-artisan p {
            font-size: 2.5rem;
            font-weight: 800;
            margin: 0;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.4); }
            70% { box-shadow: 0 0 0 20px rgba(251, 191, 36, 0); }
            100% { box-shadow: 0 0 0 0 rgba(251, 191, 36, 0); }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Artesanos en Vivo</h1>
    </div>

    <div class="kpi-container">
        <div class="kpi-card">
            <div class="kpi-number" id="total-artesanos">{{ $totalArtesanos }}</div>
            <div class="kpi-label">Artesanos</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-number" id="total-productos">{{ $totalProductos }}</div>
            <div class="kpi-label">Productos</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-number" id="total-usuarios">{{ $totalUsuarios }}</div>
            <div class="kpi-label">Usuarios</div>
        </div>
    </div>

    <div class="last-artisan" id="ultimo-artesano">
        <h2>Último Artesano Registrado:</h2>
        <p id="nombre-ultimo-artesano"></p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.Echo) {
                window.Echo.channel('panel')
                    .listen('ArtesanoCreado', (e) => {
                        console.log('¡Nuevo artesano creado!', e);

                        // 1. Actualizar contadores
                        var contador = document.getElementById('total-artesanos');
                        if (contador && e.nuevoTotal) {
                            contador.innerText = e.nuevoTotal;
                        }

                        // 2. Mostrar el último artesano (Usando nombreCompleto y especialidad)
                        if (e.nombreCompleto) {
                            document.getElementById('ultimo-artesano').style.display = 'block';
                            document.getElementById('nombre-ultimo-artesano').innerText = e.nombreCompleto + ' (' + e.especialidad + ')';
                        }

                        // 3. Hablar en voz alta
                        const mensajeVoz = `Atención. Se ha registrado un nuevo artesano: ${e.nombreCompleto || 'Desconocido'}. Especialidad: ${e.especialidad || 'Nueva'}. Total actual: ${e.nuevoTotal}`;
                        if ('speechSynthesis' in window) {
                            window.speechSynthesis.cancel();
                            const utterance = new SpeechSynthesisUtterance(mensajeVoz);
                            utterance.lang = 'es-PE';
                            utterance.rate = 1;
                            window.speechSynthesis.speak(utterance);
                        }
                    });
            }
        });
    </script>
</body>
</html>