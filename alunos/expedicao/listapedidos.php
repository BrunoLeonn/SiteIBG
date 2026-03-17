<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Projeto JDAlimentos</title>   

    <!-- Bootstrap core CSS -->
<link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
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
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Controle de Pedidos - (Expedição)</a>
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
              <img src = "../icones/pedido.png" width="20"><span data-feather="file"></span>
              Pedidos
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
          <span>Relatórios customizados</span>
         
        </h6>
        <ul class="nav flex-column mb-2">
          <li class="nav-item">
            <a class="nav-link" href="listapaes.php">
              <span data-feather="file-text"></span>
             Pães
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Outros Produtos
            </a>
          </li>      
 <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Movimentações
            </a>
          </li>    		  
        </ul>
      </div>	  
    </nav>	

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
	  
       <h6>Pedidos para Separação/Conferencia</h6>
        <div class="btn-toolbar mb-2 mb-md-0">
		<?php
        date_default_timezone_set('America/Sao_Paulo');
		$data_hoje = date('d/m/Y');
		echo 'Data: ' . $data_hoje;?>

        </div>
		 <div class="btn-toolbar mb-2 mb-md-0">          
         <a class="btn btn-sm btn-outline-secondary" href="novopedido.php" role="button">Adicionar</a>
        </div>
		 
       
      </div>

      <!--<canvas class="my-4 w-100" id="myChart" width="900" height="380"></canvas>-->
 
 
      <div class="table-responsive">
        <table class="table table-striped table-hover table-sm table-bordered">
          <thead>
            <tr>
											<th>ID Pedido</th>
                                            <th>Data Emissão</th>
                                            <th>Cliente</th>                                           
                                            <th>Entrega</th>
											 <th>Rota</th>
                                            <th>Status</th>
											
            </tr>
          </thead>
          <tbody>
            <tr>
              <?php
                                    include 'include.php';
                                    $sql = "SELECT * FROM pedidos ORDER BY dataemissao ";
                                    $result = mysqli_query($conn, $sql);
                                    while ($row = mysqli_fetch_assoc($result)) {
										
										$dataemissao = $row['dataemissao'];
										$idpedido = $row['idpedido'];
										$codcliente = $row['codcliente'];
										$nomecliente = $row['nomecliente'];
										$entrega = $row['dataentrega'];
										$vendedor = $row['vendedor'];
										$status = $row['status'];										
                                        $acompanhamento = utf8_decode($row['acomp']);
										$rota = $row['rota'];							
										
										
										?>
										 <td><?php echo $idpedido;?></td>
										    <td><?php echo date('d/m/Y', strtotime($dataemissao)); ?></td>
                                            <td><?php echo $nomecliente;?></td>
											 <td><?php echo date('d/m/Y', strtotime($entrega)); ?></td>
                                            <td><?php echo $rota;?></td>
                                                                              
                                            <td><?php echo utf8_encode($acompanhamento);?></td>
											<Form method="post" action="visualpedido.php">
											<td><button type="submit" class="btn btn-light btn-sm"><img src="../icones/pedido.png" width="15" title="Edita"></button></td>
											<input type="hidden" name="idpedido" value="<?php echo $idpedido;?>" >
											</form> 
											<form method="POST" action="">
											<td><button type="button" class="btn btn-light btn-sm" onclick="confirmarExclusao(<?php echo $idpedido; ?>)">
												<img src="../icones/delete.png" width="15" title="Excluir">
											</button></td>
											<input type="hidden" name="idpedido" value="<?php echo $idpedido;?>" >
											</form>
											<Form method="post" action="classifica.php">
											<td><button type="submit" class="btn btn-light btn-sm"><img src="../icones/class.png" width="15" title="Edita"></button></td>
											<input type="hidden" name="idpedido" value="<?php echo $idpedido;?>" >
											</form> 
											
											</td>
            </tr>
        
		  <?php }?>
									  </tbody>
        </table>
      </div>
    </main>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="addproduto" tabindex="-1" aria-labelledby="modalCadastrarProdutoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCadastrarProdutoLabel">Cadastrar Produto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formCadastrarProduto" method="POST" action="processa_prod.php">
        <div class="modal-body">
          <div class="row g-2">
            <!-- ID Interno -->
            <div class="col-md-6">
              <label for="codinterno" class="form-label">ID Interno</label>
              <input type="text" class="form-control form-control-sm" id="codinterno" name="codinterno" required>
            </div>
            <!-- Categoria -->
            <div class="col-md-6">
              <label for="categoria" class="form-label">Categoria</label>
              <select class="form-select form-select-sm" id="categoria" name="categoria" required>
                <option selected disabled>Selecione...</option>
                <option value="alimentos">Pastel</option>
                <option value="bebidas">Calzone</option>
                <option value="limpeza">Doces</option>
                <!-- Adicione mais categorias conforme necessário -->
              </select>
            </div>
          </div>
          <div class="row g-2 mt-2">
            <!-- Descrição -->
            <div class="col-md-12">
              <label for="descricao" class="form-label">Descrição</label>
              <input type="text" class="form-control form-control-sm" id="descricao" name="descricao" required>
            </div>
          </div>
          <div class="row g-2 mt-2">
            
            <!-- Unidade de Referência -->
            <div class="col-md-4">
              <label for="undref" class="form-label">Unidade Ref.</label>
              <input type="text" class="form-control form-control-sm" id="undref" name="undref" required>
            </div>
			<!-- Unidade de Referência -->
			 <div class="col-md-4">
              <label for="emb" class="form-label">Embalagem</label>
              <input type="text" class="form-control form-control-sm" id="emb" name="emb" required>
            </div>
            <!-- Validade -->
            <div class="col-md-4">
              <label for="validade" class="form-label">Validade</label>
              <input type="date" class="form-control form-control-sm" id="validade" name="validade" >
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
        </div>
		
		
      </form>
    </div>
  </div>
</div>

<!--Editar produtos-->

<!-- Modal -->
<div class="modal fade" id="edtproduto" tabindex="-1" aria-labelledby="modalCadastrarProdutoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCadastrarProdutoLabel">Editar Produto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formCadastrarProduto" method="POST" action="processa_prod.php">
        <div class="modal-body">
          <!-- Campo oculto para o ID do produto -->
          <input type="hidden" id="idproduto" name="idproduto">
          <div class="row g-2">
            <!-- ID Interno -->
            <div class="col-md-6">
              <label for="codinterno" class="form-label">ID Interno</label>
              <input type="text" class="form-control form-control-sm" id="codinterno" name="codinterno" required>
            </div>
            <!-- Categoria -->
            <div class="col-md-6">
              <label for="categoria" class="form-label">Categoria</label>
              <select class="form-select form-select-sm" id="categoria" name="categoria" required>
                <option selected disabled>Selecione...</option>
                <option value="alimentos">Pastel</option>
                <option value="bebidas">Calzone</option>
                <option value="limpeza">Doces</option>
              </select>
            </div>
          </div>
          <div class="row g-2 mt-2">
            <!-- Descrição -->
            <div class="col-md-12">
              <label for="descricao" class="form-label">Descrição</label>
              <input type="text" class="form-control form-control-sm" id="descricao" name="descricao" required>
            </div>
          </div>
          <div class="row g-2 mt-2">
            <!-- Unidade de Referência -->
            <div class="col-md-4">
              <label for="undref" class="form-label">Unidade Ref.</label>
              <input type="text" class="form-control form-control-sm" id="undref" name="undref" required>
            </div>
            <div class="col-md-4">
              <label for="emb" class="form-label">Embalagem</label>
              <input type="text" class="form-control form-control-sm" id="emb" name="emb" required>
            </div>
            <!-- Validade -->
            <div class="col-md-4">
              <label for="validade" class="form-label">Validade</label>
              <input type="date" class="form-control form-control-sm" id="validade" name="validade">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
        </div>
		
		
      </form>
    </div>
  </div>
</div>

<?php mysqli_close($conn);?>



<!-- Script Bootstrap (se necessário) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmarExclusao(idpedido) {
    if (confirm("Tem certeza que deseja excluir este pedido?")) {
        // Redireciona para o arquivo PHP com o ID do pedido
        window.location.href = 'excluir_pedido.php?idpedido=' + idpedido;
    }
}
</script>
      
  </body>
</html>
