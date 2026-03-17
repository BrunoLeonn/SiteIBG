<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Importa o Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilos personalizados baseados nas cores da Norte Motors */
        body {
            background-color: #0d4f91; /* Cinza claro para o fundo */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            max-width: 380px;
            padding: 2rem;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .login-title {
            color: #0d4f91; 
			
        }
        .btn-custom {
            background-color: #0d4f91; 
            color: #fff;
            border: none;
        }
        .btn-custom:hover {
            background-color: #94baf7; /* Tom mais escuro ao passar o mouse */
        }
        .form-label {
            color: #555; /* Cinza suave */
        }
    </style>
</head>
<body>
    <div class="login-container">
	<ul class="nav justify-content-end">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="https://institutobrunogaspar.com.br" title="Fechar">X</a>
  </li>
  
</ul>
        		<!--<a href="../"><img src="secretaria/icones/return.png" width="30" title="Retorne ao site"></a>-->
				<h3 class="login-title text-center mb-4"><img src="img/logo.png" width="50">Acesso interno</h3>
        <form  method="post" action="processa_login.php" autocomplete="off">
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuário:</label>
                <input type="text" id="usuario" name="usuario" class="form-control" placeholder="Digite seu usuário" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha:</label>
                <input type="password" id="senha" name="senha" class="form-control" placeholder="Digite sua senha" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-custom">Entrar</button>
		
            </div>
        </form>
    </div>

    <!-- Bootstrap JS (opcional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script>
        // Verifica se há um parâmetro de erro na URL
        const params = new URLSearchParams(window.location.search);
        if (params.has('error')) {
            alert('Usuário ou senha estão incorretos.');
        }
    </script>
</body>
</html>
