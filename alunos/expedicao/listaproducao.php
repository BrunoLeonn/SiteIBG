<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Projeto JDAlimentos</title>   

   <!-- Bootstrap core CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- JS do Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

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

    <!-- Custom styles for this template -->
    <link href="dashboard.css" rel="stylesheet">
  </head>
  <body>
    
<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Controle de Transferencias - Produção</a>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
 
  <div class="navbar-nav">
    
  </div>
</header>

<div class="container-fluid">
  <div class="row">
    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
		
		<li class="nav-item">
            <a class="nav-link active" href="">
              <img src="../icones/transf3.png" width="20"><span data-feather="file"><span data-feather="file"></span>
              Transferencias
            </a>
          </li>
                  
          <li class="nav-item">
            <a class="nav-link" href="index.php">
               <img src="../icones/logout3.png" width="20"><span data-feather="file"><span data-feather="bar-chart-2"></span>
              Retorna
            </a>
          </li>
          
        </ul>


        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
          <p>Relatórios customizados</p>
         
        </h6>
        <ul class="nav flex-column mb-2">
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
             Movimentação por produto
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Movimentação por período
            </a>
          </li>          
        </ul>
      </div>	  
    </nav>	

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
	  
       <h6>Histórico de Transferencias</h6>
        <div class="btn-toolbar mb-2 mb-md-0">

        <form method="GET" class="d-flex">
    <input type="date" class="form-control-sm" name="filtrobusca" value="<?php echo isset($_GET['filtrobusca']) ? $_GET['filtrobusca'] : ''; ?>">
    <button type="submit" class="btn btn-primary ms-2 btn-sm">Buscar</button>
</form>

<?php
include 'include.php';
$filtroData = isset($_GET['filtrobusca']) ? $_GET['filtrobusca'] : '';

// Monta a consulta com filtro, se aplicável
$sql = "SELECT * FROM transfestprod";
if (!empty($filtroData)) {
    $sql .= " WHERE datatransf = '" . mysqli_real_escape_string($conn, $filtroData) . "'";
}
$sql .= " ORDER BY datatransf";

$result = mysqli_query($conn, $sql);
?>

        </div>
		 
      </div>
 
      <div class="table-responsive">
         <table class="table table-striped table-sm table-bordered">
		
          <thead>
            <tr>
											<th>ID</th>
                                            <th>Data Transf.</th>
                                            <th>Responsavel</th>                                           
                                           <th>Produto</th>
                                            <th>Qtde</th>
											
											<th>Validade</th>
											<th>Dt Rec</th>
											<th>Rec por</th>
										<th></th>
										
            </tr>
          </thead>
          <tbody >
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $datatransf = $row['datatransf'];
                $resp = $row['responsavel'];
                $produto = $row['produto'];
                $qtdetransf = $row['qtdetransf'];								
                $datarec = $row['datarec'];										
                $undref = $row['undref'];
                $nomerec = $row['nomerec'];							
                $validade = $row['validade'];
                $hortransf = $row['hortransf'];
            ?>
            <tr>
                <td><?php echo $id;?></td>
                <td><?php echo date('d/m/Y', strtotime($datatransf)).'-'. substr($hortransf, 0, 5); ?></td>
                <td><?php echo $resp;?></td>
                <td><?php echo $produto;?></td>											
                <td><?php echo $qtdetransf;?></td>                                                                              
                
                <td><?php echo date('d/m/Y', strtotime($validade));?></td>
                <td><?php echo $nomerec;?></td>
				<th></th>
				<form method="post" action="delete_transf.php" onsubmit="return confirmDelete();">
    <td>
        <button type="submit" class="btn btn-light btn-sm">
            <img src="../icones/delete2.png" width="20" alt="Excluir">
        </button>
		
    </td>
	<input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="hidden" name="produto" value="<?php echo $produto; ?>">
	<input type="hidden" name="qtdetransf" value="<?php echo $qtdetransf; ?>">
</form>
            </tr>
            <?php } ?>
          </tbody>
		  
        </table>
      </div>
    </main>
  </div>
</div>



<?php mysqli_close($conn);?>

<!-- Script Bootstrap (se necessário) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>

     
							
							<script>
  function confirmDelete() {
    return confirm("Tem certeza que deseja deletar este produto?");
  }
</script>
  </body>
</html>
