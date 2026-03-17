<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entre em Contato - Andreara MediaWorks</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #b0e0e6, #fadadd, #a7dbd8);
            background-size: 400% 400%;
            animation: gradient 10s ease infinite;
            margin: 0;
            padding: 0;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 15px 0;
            backdrop-filter: blur(10px);
        }

        .container {
            max-width: 800px;
        }

        .contact-info {
            margin-top: 50px;
        }

        .contact-info h2 {
            font-size: 2.5rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 30px;
        }

        .contact-info p {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .social-icons {
            margin: 20px 0;
            text-align: center;
        }

        .social-icons a {
            margin: 0 15px;
            font-size: 1.5rem;
            color: #333;
            transition: color 0.3s ease;
        }

        .social-icons a:hover {
            color: #4682B4;
        }

        footer {
            background-color: #333;
            color: white;
            padding: 20px 0;
            margin-top: 50px;
            text-align: center;
        }

        footer p {
            margin: 0;
        }

        /* Estilo do formulário */
        .contact-form {
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .contact-form h3 {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .contact-form .form-control {
            border-radius: 5px;
            box-shadow: none;
            border: 1px solid #ccc;
            padding: 10px;
        }

        .contact-form .btn-primary {
            background-color: #4682B4;
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            border-radius: 5px;
        }

        .contact-form .btn-primary:hover {
            background-color: #5A9BD5;
        }

        /* Botão flutuante do WhatsApp */
        .whatsapp-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #25D366;
            color: white;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            text-decoration: none;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .whatsapp-button:hover {
            background-color: #20b158;
            text-decoration: none;
        }
    </style>
</head>
<body>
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

    <section class="container contact-info mt-5">
        <h2>Entre em Contato</h2>
        <p><strong>WhatsApp:</strong> <a href="https://wa.me/554899331358" target="_blank">48 99331-358</a></p>
        <p><strong>E-mail:</strong> <a href="mailto:criacoesdaandreara@gmail.com">criacoesdaandreara@gmail.com</a></p>
        <p>Atendo todo o Brasil</p>

        <h3 class="mt-4">Acesse e siga minhas contas no Instagram:</h3>
        <div class="social-icons">
            <a href="https://www.instagram.com/andrearamediaworks/" target="_blank"><i class="bi bi-instagram"></i> @andrearamediaworks</a>
            <a href="https://www.instagram.com/todasporamor/" target="_blank"><i class="bi bi-instagram"></i> @todasporamor</a><p>
            </p><a href="https://www.instagram.com/custoffice_brasil/" target="_blank"><i class="bi bi-instagram"></i> @custoffice_brasil</a>
            <a href="https://www.instagram.com/andrearapetzinger/" target="_blank"><i class="bi bi-instagram"></i> @andrearapetzinger</a>
        </div>
        <p class="text-center mt-3">Siga-me para não perder nenhuma dica!</p>
    </section>

    <!-- Formulário de contato -->
    <section class="container mt-5">
        <div class="contact-form">
            <h3>Envie uma mensagem</h3>
            <form action="send_email.php" method="POST">
                <div class="mb-3">
                    <label for="nome" class="form-label">Seu Nome</label>
                    <input type="text" class="form-control" id="nome" name="nome" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Seu E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="mensagem" class="form-label">Sua Mensagem</label>
                    <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Enviar Mensagem</button>
            </form>
        </div>
    </section>

    <!-- Botão flutuante do WhatsApp -->
    <a href="https://wa.me/554899331358" class="whatsapp-button" target="_blank" aria-label="Entre em contato pelo WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Rodapé com redes sociais -->
    <footer class="text-center">
        <p>&copy; 2024 Andreara MediaWorks - Todos os direitos reservados</p>
        <div class="social-icons">
            <a href="https://www.instagram.com/andrearamediaworks/" target="_blank"><i class="bi bi-instagram"></i></a>
            <a href="https://www.facebook.com/andrearamediaworks" target="_blank"><i class="bi bi-facebook"></i></a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
