<?php
session_start();
$erro = isset($_GET['erro']) ? $_GET['erro'] : '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>CustOffice | Login Consultor</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Ícones -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      background: linear-gradient(180deg, #f8f9fb, #e9eef5);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Public Sans", "Segoe UI", sans-serif;
      color: #333;
    }

    .login-card {
      background: #ffffff;
      border: 1px solid #e5e9f2;
      border-radius: 1rem;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      overflow: hidden;
      transition: all 0.3s ease;
      animation: fadeIn 0.8s ease;
    }

    .login-card:hover {
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      transform: translateY(-2px);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-header {
      background: #f3f5fa;
      text-align: center;
      padding: 2rem 1rem 1.5rem;
      border-bottom: 1px solid #dee2e6;
    }

    .login-header h4 {
      color: #0d6efd;
      font-weight: 600;
      margin-bottom: 0.3rem;
    }

    .login-header p {
      color: #6c757d;
      font-size: 0.9rem;
    }

    .form-control {
      border-radius: 0.5rem;
      padding-left: 2.3rem;
      border: 1px solid #d1d7e0;
      transition: box-shadow 0.3s ease;
    }

    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.15rem rgba(13,110,253,0.15);
    }

    .input-icon {
      position: absolute;
      left: 12px;
      top: 10px;
      color: #6c757d;
    }

    .btn-login {
      background: #0d6efd;
      border: none;
      border-radius: 0.5rem;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background: #0b5ed7;
      transform: translateY(-1px);
      box-shadow: 0 5px 12px rgba(13,110,253,0.2);
    }

    .footer-text {
      font-size: 0.85rem;
      color: #6c757d;
      text-align: center;
      margin-top: 1rem;
    }
  </style>
</head>

<body>
  <div class="container px-4">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="card login-card">
          <div class="login-header">
            <h4><i class="fa-solid fa-user-tie me-2"></i>Login Consultor</h4>
            <p>Acesse o painel de agenciamento</p>
          </div>

          <div class="card-body p-4">
            <?php if ($erro): ?>
              <div class="alert alert-danger text-center shadow-sm"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <form method="POST" action="processa_login.php" autocomplete="off">
              <div class="mb-3 position-relative">
                <i class="fa-solid fa-user input-icon"></i>
                <input type="text" name="usuario" class="form-control" placeholder="Usuário" required>
              </div>

              <div class="mb-3 position-relative">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" name="senha" class="form-control" placeholder="Senha" required>
              </div>

              <button type="submit" class="btn btn-login w-100 py-2 text-white fw-semibold">
                <i class="fa-solid fa-right-to-bracket me-2"></i>Entrar
              </button>
            </form>

            <div class="footer-text mt-3">
              <span>&copy; <?= date('Y') ?> CustOffice — Todos os direitos reservados</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
