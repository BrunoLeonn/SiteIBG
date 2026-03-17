<?php 
// Conexão com o banco de dados
include 'include.php';
 $idpedido = mysqli_real_escape_string($conn, $_POST['idpedido']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos cadastrados</title>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	  <link href="dashboard.css" rel="stylesheet">

    <style>
	/* Ajuste de largura para os campos */
table input[name="produtoDescricao[]"] {
    min-width:350px;
}

table th, table td {
    white-space: nowrap;
}

        .nota-card {
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .form-row {
            display: flex;
            justify-content: space-between;
        }
        .form-group {
            flex: 1;
            margin-right: 15px;
        }
        .form-group:last-child {
            margin-right: 0;
        }
    </style>
	    <style>
        body {
            font-size: 14px;
        }
        .nota-card {
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
        }
        h2, h4 {
            font-size: 18px;
        }
        .form-label {
            font-size: 14px;
        }
        .form-control {
            font-size: 13px;
            padding: 6px;
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .form-group {
            flex: 1;
            min-width: 200px;
        }
        table {
            font-size: 13px;
        }
        table th, table td {
            padding: 8px;
            text-align: center;
        }
        .btn {
            font-size: 13px;
            padding: 6px 12px;
        }
    </style>
	
	
	<style>
    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>

</head>
<body>
<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 no-print" href="#">Controle de Pedidos</a>
  

  <div class="navbar-nav">
    
  </div>
</header>

<div class="container-fluid">
  <div class="row">
    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
         
          <li class="nav-item">
            <a class="nav-link active">
              <img src = "../icones/editar.png" width="20"><span data-feather="file"></span>
             Classificação de pedidos
            </a>
          </li>
          
           <li class="nav-item">
            <a class="nav-link" href="listapedidos.php">
               <img src="../icones/logout3.png" width="20"><span data-feather="file"><span data-feather="bar-chart-2"></span>
              Retorna
            </a>
          </li>       
        </ul>         
       </div>
	  </nav>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
 <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h6 class="no-print">Classificação de pedidos</h6>
		
     </div>
	 <?php $sqlped = "Select * From pedidos where idpedido = '$idpedido' ";
	       $resped = mysqli_query($conn,$sqlped);
		   
		while ($row = mysqli_fetch_assoc($resped)) {
										
										$emissao = $row['dataemissao'];
										$idpedido = $row['idpedido'];
										$codcliente = $row['codcliente'];
										$nomecliente = $row['nomecliente'];
										$cnpjcliente = $row['cnpjcliente'];
										$entrega = $row['dataentrega'];
										$vendedor = $row['vendedor'];
										$status = $row['status'];										
                                        $acompanhamento = $row['acomp'];
										$rota = $row['rota'];
										$ncaixa = $row['ncaixa'];
										$acomp = $row['acomp'];
										?>
        <form id="form-entrada-produtos" method="POST" action="processa_carreg.php">
		
            <!-- Form Row 1 -->
            <div class="form-row mb-3">
    <div class="form-group col-sm-12 col-md-3 col-lg-2">
        <label for="numpedido" class="form-label">Número Pedido</label>
        <input type="text" class="form-control" id="numpedido" name="numpedido" value="<?php echo $idpedido;?>" readonly>
    </div>
    <div class="form-group col-md-3">
        <label for="dataemissao" class="form-label">Data Emissão</label>
        <input type="date" class="form-control" id="dataemissao" name="dataemissao" value="<?php echo $emissao;?>" required>
    </div>
    <div class="form-group col-md-3">
        <label for="dataentrega" class="form-label">Data Carregamento</label>
        <input type="date" class="form-control" id="dataentrega" name="dataentrega" value="<?php echo $entrega;?>" required>
    </div>
</div>

<!-- Form Row 2 -->
<div class="form-row mb-3">
    <div class="form-group col-md-10">
        <label for="cliente" class="form-label">Cliente</label>
        <input type="text" class="form-control" id="cliente" name="cliente" value="<?php echo $nomecliente;?>" required>
    </div>
    <!--<div class="form-group col-md-3">
        <label for="cnpjcliente" class="form-label">CNPJ ou CPF</label>
        <input type="text" class="form-control" id="cnpjcliente" name="cnpjcliente" value="<?php echo $cnpjcliente;?>" required>
    </div>-->
    <div class="form-group col-md-2">
        <label for="rota" class="form-label">Rota</label>
        <input type="text" class="form-control" id="rota" name="rota" value="<?php echo $rota;?>">
    </div>
    <div class="form-group col-md-2">
        <label for="ncaixas" class="form-label">Nº Caixas</label>
        <input type="text" class="form-control" id="ncaixas" name="ncaixas" value="<?php echo $ncaixa;?>" >
    </div>
</div>

        <?php } ?>
            <!-- Tabela para itens da nota -->
             <table class="table table-sm table-bordered th-sm">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Descrição</th>
                        <th>Quantidade</th>
                        <th>Unidade</th>
						 <!--<th>P.Estoque</th>-->
						 <th>Completar</th>
						
						
                       
                    </tr>
                </thead>
                <tbody id="itenspedido">
                    <tr>
					<?php $sqlprod = "Select * From tabitenspedido Where idpedido = '$idpedido' ";
					      $resprod = mysqli_query($conn,$sqlprod);
						  while ($rowprod = mysqli_fetch_assoc($resprod)){
							 $codinterno = $rowprod['codinterno'];
							  $codigoproduto = $rowprod['codigoproduto'];
							  $descricao = $rowprod['descricaoproduto'];
							  $undref = $rowprod['undref'];
							  $qtde = $rowprod['qtdevendida'];
							  $qtdeconf = $rowprod['qtdeconf'];
							  $completar = $rowprod['completar'];
							  //$idpedido = $rowprod['idpedido'];
							  
							  ?>
						
                        <td><input type="text" class="form-control"  name="cprod[]" autocomplete="off" readonly 
						value="<?php echo $codigoproduto;?>"></td>
                        <td><input type="text" class="form-control" name="produtoDescricao[]" autocomplete="off" readonly value="<?php echo utf8_encode($descricao);?>" readonly ></td>
                        <td><input type="number" class="form-control" name="produtoQuantidade[]" autocomplete="off"  value="<?php echo $qtde;?>"readonly ></td>
                        <td><input type="text" class="form-control" name="produtoUnidade[]"  value="<?php echo $undref;?>" readonly></td>
						<input type="hidden" class="form-control" name="produtoqtdeconf[]" value="<?php echo $qtdeconf;?>" readonly >
						  <td><input type="number" class="form-control" name="produtocompletar[]" value="<?php echo $completar;?>" readonly  ></td> 
						  <input type="hidden" name="idpedido" value="<?php echo $idpedido; ?>" >
                    </tr>
						  <?php } ?>
                </tbody>                
            </table>
		
            <!-- Botões de ação -->
			<ul class="nav justify-content-end"> 
				<li class="nav-item">   
				<!-- Adicione um botão para enviar a atualização -->
			<!--<button type="submit" class="btn btn-light btn-sm" id="btcarr" name="btcarr" >
				<img src="../icones/carregado.png" width="20" title="Carregamento efetuado">
			</button>-->
			<?php


if ($acomp !== 'Carregado') {
    echo '
    <button type="submit" class="btn btn-light btn-sm" id="btcarr" name="btcarr">
        <img src="../icones/carregado.png" width="20" title="Carregamento efetuado">
    </button>';
}
?>

			</li>
			</ul>
			<nav class="nav justify-content-begin">
			<button type="button" id="btnImprimir" class="btn btn-primary .no-print">Imprime</button>&nbsp;
			
			</nav>
			
            
			
        </form>
		
    </div>
</div>


<script>
document.getElementById('btnImprimir').addEventListener('click', function() {
    window.print();
});
</script>

</body>
</html>
