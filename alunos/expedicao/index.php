<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Dashboard Industria</title>
    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
    <link href="dashboard.css" rel="stylesheet">
  </head>
  <body>
  
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
      <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">
        <img src="../icones/expedicao.png" width="20">Expedição
      </a>
      <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar-nav"></div>
    </header>

    <div class="container-fluid">
      <div class="row">
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
          <div class="position-sticky pt-3">
            <ul class="nav flex-column">
              <li class="nav-item">
                <a class="nav-link" href="estoque.php">
                  <img src="../icones/estoque.png" width="20"> Estoque
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="listapedidos.php">
                  <img src="../icones/pedido.png" width="20"> Pedidos
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">
                  <img src="../icones/logistica.png" width="20"> Logistica
                </a>
              </li>
              
			   <li class="nav-item">
                <a class="nav-link" href="listaproducao.php">
                  <img src="../icones/transf3.png" width="20"> Transferencias
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../logout.php">
                  <img src="../icones/logout3.png" width="20"> Logout
                </a>
              </li>
            </ul>
          </div>
        </nav>

        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 d-flex justify-content-center align-items-center vh-100">
          <img src="../icones/logojd.jpg" alt="Logo" class="img-fluid">
        </div>
      </div>
    </div>

    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
