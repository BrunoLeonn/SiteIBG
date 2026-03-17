<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfólio de Vídeos - Andreara MediaWorks</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        /* Fundo com gradiente animado */
        body {
            background: linear-gradient(135deg, #b8e0f4, #f8d3e3, #d3f8e2);
            background-size: 200% 200%;
            animation: gradient 10s ease infinite;
            color: #333;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
            padding: 0;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Estilo da Navbar */
        .navbar {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 15px;
        }

        /* Estilos do portfólio de vídeos */
        .portfolio-video {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .portfolio-video .video-card {
            width: 100%;
            max-width: 500px;
            text-align: center;
            margin-bottom: 20px;
        }

        .portfolio-video video {
            border-radius: 10px;
            width: 100%;
            max-width: 100%;
            transition: transform 0.3s ease;
        }

        .portfolio-video video:hover {
            transform: scale(1.05);
        }

        /* Estilo do rodapé */
        footer {
            padding: 10px 0;
            background-color: rgba(255, 255, 255, 0.7);
            text-align: center;
            color: #333;
		
        }
		  /* Botão flutuante do WhatsApp */
        .whatsapp-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #25d366; /* Cor oficial do WhatsApp */
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px; /* Ícone maior */
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            transition: background-color 0.3s ease;
        }

        .whatsapp-button:hover {
            background-color: #128C7E; /* Cor ao passar o mouse */
            text-decoration: none;
        }

        .whatsapp-button i {
            pointer-events: none; /* Evita a interação com o ícone diretamente */
        }

        /* Estilos para o ícone no botão */
        .bi-whatsapp {
            font-size: 1.6em; /* Tamanho do ícone */
        }
    </style>
</head>
<body>
    <!-- Barra de Navegação -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">Andreara MediaWorks</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                  <li class="nav-item"><a class="nav-link" href="sobre.php">Sobre Mim</a></li>
                    <li class="nav-item"><a class="nav-link" href="portfoliodesigners.php">Portfólio de Designers</a></li>
					<li class="nav-item"><a class="nav-link" href="portifoliodevideos.php">Portfólio de Vídeos</a></li>
					<li class="nav-item"><a class="nav-link" href="Contato.php">Entre em contato</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Portfólio de Vídeos -->
    <section class="container my-5">
        <h3 class="text-center mb-4">Portfólio de Vídeos</h3>
        <div class="portfolio-video">
            <!-- Vídeos 1 a 15 -->
          
            <!-- Portfólio 1 a 15 -->
<section class="container my-5">
    <h3 class="text-center mb-4">Vídeos</h3>
    <div class="row justify-content-center">
        <!-- Vídeos 1 a 15 -->
        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video1_thumbnail.jpg" onclick="window.open('videos/video1.mp4', '_blank')">
                <source src="videos/video1.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video2_thumbnail.jpg" onclick="window.open('videos/video2.mp4', '_blank')">
                <source src="videos/video2.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video3_thumbnail.jpg" onclick="window.open('videos/video3.mp4', '_blank')">
                <source src="videos/video3.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video4_thumbnail.jpg" onclick="window.open('videos/video4.mp4', '_blank')">
                <source src="videos/video4.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <!-- Repita até o vídeo 15 -->
        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video5_thumbnail.jpg" onclick="window.open('videos/video5.mp4', '_blank')">
                <source src="videos/video5.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video6_thumbnail.jpg" onclick="window.open('videos/video6.mp4', '_blank')">
                <source src="videos/video6.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video7_thumbnail.jpg" onclick="window.open('videos/video7.mp4', '_blank')">
                <source src="videos/video7.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video8_thumbnail.jpg" onclick="window.open('videos/video8.mp4', '_blank')">
                <source src="videos/video8.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video9_thumbnail.jpg" onclick="window.open('videos/video9.mp4', '_blank')">
                <source src="videos/video9.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video10_thumbnail.jpg" onclick="window.open('videos/video10.mp4', '_blank')">
                <source src="videos/video10.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video11_thumbnail.jpg" onclick="window.open('videos/video11.mp4', '_blank')">
                <source src="videos/video11.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video12_thumbnail.jpg" onclick="window.open('videos/video12.mp4', '_blank')">
                <source src="videos/video12.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video13_thumbnail.jpg" onclick="window.open('videos/video13.mp4', '_blank')">
                <source src="videos/video13.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video14_thumbnail.jpg" onclick="window.open('videos/video14.mp4', '_blank')">
                <source src="videos/video14.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>

        <div class="col-md-6 text-center">
            <video class="video-preview mb-4" width="100%" poster="videos/video15_thumbnail.jpg" onclick="window.open('videos/video15.mp4', '_blank')">
                <source src="videos/video15.mp4" type="video/mp4">
                Seu navegador não suporta vídeo.
            </video>
            <p> </p>
        </div>
    </div>
</section>

<!-- Botão flutuante do WhatsApp -->
    <a href="https://wa.me/5548999331358?text=Olá! Gostaria de mais informações." class="whatsapp-button" target="_blank" aria-label="Entre em contato pelo WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Script para pré-visualizar vídeos ao passar o mouse -->
    <script>
        document.querySelectorAll('.video-preview').forEach(video => {
            video.addEventListener('mouseenter', () => {
                video.play();
            });
            video.addEventListener('mouseleave', () => {
                video.pause();
                video.currentTime = 0;
            });
        });
    </script>

   <!-- Rodapé com ícones sociais -->
<footer>
    <p>&copy; 2024 Andreara MediaWorks - Todos os direitos reservados</p>
    <div class="social-icons">
        <a href="https://www.instagram.com/andrearamediaworks/" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        <a href="https://www.facebook.com/andrearamediaworks" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

             
