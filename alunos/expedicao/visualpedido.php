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
             Edição de pedidos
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
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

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
										?>
        <form id="form-entrada-produtos" method="POST" action="edita_pedido.php">
            <!-- Form Row 1 -->
            <div class="form-row mb-3">
    <div class="form-group col-sm-12 col-md-3 col-lg-2">
        <label for="numpedido" class="form-label">Número Pedido</label>
        <input type="text" class="form-control" id="numpedido" name="numpedido" value="<?php echo $idpedido;?>" readonly >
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
             <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th style="width: 40px;">Código</th>
                        <th style="width: 40px;">Descrição</th>
                        <th style="width: 40px;">Qtde</th>
                        <th style="width: 40px;">UndRef</th>
						 <!--<th>P.Estoque</th>-->
						 <th style="width: 50px;">Completar</th>
						
						
                       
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
							  $categoria = $rowprod['categoria'];
							  
							  ?>
						
                        <td><input type="text" class="form-control"  name="cprod[]" autocomplete="off" required onchange="buscarProduto(this)"
						value="<?php echo $codigoproduto;?>" autocomplete="off" style="width: 70px;"></td>
                        <td ><input type="text" class="form-control " name="produtoDescricao[]" autocomplete="off" readonly value="<?php echo utf8_encode($descricao);?>" required style="width: 100px;" ></td>
                        <td style="text-align: center;"><input type="number" class="form-control" name="produtoQuantidade[]" autocomplete="off"  value="<?php echo $qtde;?>"  required style="width: 60px;"></td>
                        <td><input type="text" class="form-control" name="produtoUnidade[]"  value="<?php echo $undref;?>" style="width: 60px;"></td>
						<td><input type="number" class="form-control" name="produtocompletar[]" value="<?php echo $completar;?>" style="width: 70px;"  ></td>
					<input type="hidden" class="form-control" name="produtoqtdeconf[]" value="<?php echo $qtdeconf;?>" style="width: 60px;" >	
					
                    </tr>
						  <?php } ?>
                </tbody>                
            </table>
		
            <!-- Botões de ação -->
			
            <nav class="nav justify-content-end ">
                <input type="hidden" name="idpedido" value="<?php echo $idpedido; ?>">
				 
				<button type="button" class="btn btn-primary .no-print " id="addItem">Add Item</button>&nbsp;
				<button type="submit" class="btn btn-success">Salvar</button>&nbsp;
                <a href="listapedidos.php" type="button" class="btn btn-danger">Fechar</a>
				
            </nav>
			<nav class="nav justify-content-begin">
			<button type="button" id="btnImprimir" class="btn btn-primary .no-print">Imprime</button>&nbsp;
			</nav>
			
        </form>
    </div>
</div>
<script>
    // Função para buscar produto via AJAX
    function buscarProduto(element) {
        let cprod = element.value.trim();
        if (cprod === "") {
            alert("Por favor, insira um código de produto.");
            return;
        }

        $.ajax({
            url: 'buscar_produto.php',
            type: 'POST',
            data: { cprod: cprod },
            success: function(response) {
                let produto = JSON.parse(response);
                if (produto) {
                    $(element).closest('tr').find('input[name="produtoDescricao[]"]').val(produto.descricao);
                    //$(element).closest('tr').find('input[name="produtoQuantidade[]"]').val(produto.qtde);
                    $(element).closest('tr').find('input[name="produtoUnidade[]"]').val(produto.undref);
					 $(element).closest('tr').find('input[name="produtoqtdeconf[]"]').val(produto.qtde);
					 $(element).closest('tr').find('input[name="produtocompletar[]"]').val(produto.qtde - produto.qtdeconf);
                   // $(element).closest('tr').find('input[name="produtoPrecoUnitario[]"]').val(produto.custo);
                    //$(element).closest('tr').find('input[name="produtoValorTotal[]"]').val((produto.qtde * produto.custo).toFixed(2));
                } else {
                    alert("Produto não encontrado.");
                    //limparCampos(element);
                }
                atualizarTotalNota();
            },
            error: function() {
                alert("Erro na requisição. Tente novamente mais tarde.");
            }
        });
    }

    // Função para limpar campos de produto
    function limparCampos(element) {
        $(element).closest('tr').find('input').val('');
    }

    // Adicionar novos itens à tabela
    $('#addItem').on('click', function() {
        $('#itenspedido').append(`
            <tr>
                <td><input type="text" class="form-control" name="cprod[]" required onchange="buscarProduto(this)"></td>
                <td><input type="text" class="form-control" name="produtoDescricao[]" required></td>
                <td><input type="number" class="form-control" name="produtoQuantidade[]" required></td>
                <td><input type="text" class="form-control" name="produtoUnidade[]" required></td>
				<td><input type="text" class="form-control" name="produtoqtdeconf[]" required></td>
				<td><input type="number" class="form-control" name="produtocompletar[]" required></td>
                
            </tr>
        `);
    });


    // Adiciona o novo item na tabela
    $('#itensNota').append(novoItem);

    // Coloca o foco no campo cprod[] do novo item
    $('#itensNota tr:last-child input[name="cprod[]"]').focus();
    
   
</script>
<script>
document.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault(); // Impede o submit padrão

        const form = e.target.form;
        const index = Array.prototype.indexOf.call(form.elements, e.target);

        // Se o foco estiver no botão "Adicionar", aciona o click e foca no novo campo
        if (e.target.type === 'submit' || e.target.id === 'addItem') {
            e.target.click();

            // Localiza o último campo adicionado
            const novosCampos = document.querySelectorAll('codinterno');
            if (novosCampos.length > 0) {
                novosCampos[novosCampos.length - 1].focus();
            }
        } 
        // Caso contrário, foca no próximo campo do formulário
        else if (form.elements[index + 1]) {
            form.elements[index + 1].focus();
        }
    }
});


// Evento delegado para atualizar campo produtocompletar[] ao sair de produtoQuantidade[]
$(document).on('blur', 'input[name="produtoQuantidade[]"]', function() {
    let row = $(this).closest('tr');
    let quantidade = parseFloat($(this).val()) || 0;
    let qtdeConf = parseFloat(row.find('input[name="produtoqtdeconf[]"]').val()) || 0;

    // Verificar se quantidade é maior que qtdeConf antes de atualizar produtocompletar[]
    if (quantidade > qtdeConf) {
        let completar = quantidade - qtdeConf;
        row.find('input[name="produtocompletar[]"]').val(completar.toFixed(2));
    } else {
        row.find('input[name="produtocompletar[]"]').val(0);  // Zerar caso a condição não seja atendida
    }

    atualizarTotalNota();  // Caso precise atualizar valores totais
});

</script>
<script>
document.getElementById('btnImprimir').addEventListener('click', function() {
    window.print();
});
</script>
</body>
</html>
