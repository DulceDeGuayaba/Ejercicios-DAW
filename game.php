<?php
session_start();

// Si no hay sesión iniciada, redirigimos al login
if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novela Visual</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Berkshire+Swash&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            overflow: hidden;
        }

        /* Estilos del video de introducción */
        #intro-video {
            position: fixed;
            width: 100%;
            height: 100vh;
            object-fit: cover;
            z-index: 2;
        }

        /* Estilos de la pantalla de inicio */
        #home,
        #game-screen {
            display: none;
            width: 100%;
            height: 100vh;
            background-size: cover;
            background-position: center;
            text-align: center;
        }

        #home {
            background-image: url('img/corazonmorado.jpg'); /* Reemplaza con tu imagen de fondo */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
        }

        /* Animación de movimiento */
        @keyframes moveElement {
            0% { transform: translateX(0); }
            50% { transform: translateX(10px); }
            100% { transform: translateX(0); }
        }

        /* Estilos del logo */
        .logo {
            font-size: 10rem;
            color: #ffb3e6; /* Rosa claro */
            font-family: 'Berkshire Swash', cursive;
            text-shadow: 2px 2px 0 #f48fb1, 
                         4px 4px 0 #e57399, 
                         6px 6px 0 #d16f91, 
                         8px 8px 0 #b65a7c, 
                         10px 10px 30px rgba(0, 0, 0, 0.3);
            animation: moveElement 2s ease-in-out infinite; /* Movimiento suave */
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo::after {
            content: "✨"; /* Emoji */
            font-size: 1.2em;
        }

        /* Estilos del botón "Inicio" */
        #start-btn {
            padding: 15px 30px;
            font-size: 2rem;
            font-family: 'Berkshire Swash', cursive;
            background: #ffb3e6; /* Rosa claro */
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 15px;
            box-shadow: 2px 2px 0 #f48fb1, 
                        4px 4px 0 #e57399, 
                        6px 6px 0 #d16f91, 
                        8px 8px 0 #b65a7c, 
                        10px 10px 30px rgba(0, 0, 0, 0.3);
            animation: moveElement 2s ease-in-out infinite; /* Movimiento */
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 20px;
        }

        /* Efecto cuando el usuario pasa el mouse sobre el botón */
        #start-btn:hover {
            transform: scale(1.1);
            box-shadow: 4px 4px 0 #f48fb1, 
                        6px 6px 0 #e57399, 
                        8px 8px 0 #d16f91, 
                        10px 10px 0 #b65a7c, 
                        12px 12px 30px rgba(0, 0, 0, 0.3);
        }

        
    </style>
</head>

<body>
    <video id="intro-video" src="inicio.mp4" autoplay muted></video>

    <div id="home">
        <h1 class="logo">VIDA DIVA</h1>
        <button id="start-btn">Inicio</button>
    </div>

    <script>
        const video = document.getElementById('intro-video');
        const homeScreen = document.getElementById('home');
        const startBtn = document.getElementById('start-btn');

        video.onended = () => {
            video.style.display = 'none';
            homeScreen.style.display = 'flex';
        };

        startBtn.onclick = () => {
            window.location.href = 'juego.php';
        };
    </script>
</body>

</html>