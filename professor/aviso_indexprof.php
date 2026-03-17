<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aviso de Falta de Pagamento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background-color: #f8f9fa;
        font-family: "Segoe UI", sans-serif;
      }

      .alert-card {
        max-width: 600px;
        margin: 50px auto;
        border-left: 8px solid #dc3545;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-radius: 12px;
      }

      .alert-header {
        background-color: #dc3545;
        color: white;
        padding: 1rem 1.5rem;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
      }

      .alert-body {
        padding: 1.5rem;
        color: #343a40;
      }

      .alert-body ul {
        padding-left: 1.2rem;
      }

      .btn-renovar {
        background-color: #dc3545;
        color: white;
        border-radius: 6px;
        transition: 0.3s;
      }

      .btn-renovar:hover {
        background-color: #bb2d3b;
      }
    </style>
  </head>
  <body>

    <div class="card alert-card">
      <div class="alert-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Aviso Importante</h5>
        <span class="badge bg-light text-danger">Pagamento Pendente</span>
      </div>
      <div class="alert-body">
        <p><strong>Prezado cliente,</strong></p>
        <p>Identificamos que ainda <strong>não foi verificado o pagamento</strong> referente à renovação dos seguintes serviços:</p>
        <ul>
          <li>Hospedagem do site</li>
          <li>Certificado SSL</li>
          <li>Banco de Dados</li>
        </ul>
        <p>Evite a suspensão dos serviços. Regularize a situação o quanto antes para manter seu site no ar com segurança.</p>
        <div class="text-center mt-4">
          <a href="https://login-new.locaweb.com.br/login?service=http%3A%2F%2Fpainelhospedagem.locaweb.com.br%2Fversion%2Fcheck%3Fservice%3Dhospedagem" class="btn btn-renovar px-4 py-2">Renovar Agora</a>
        </div>
      </div>
    </div>

    <!-- Bootstrap Icons (opcional para ícones) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  </body>
</html>
