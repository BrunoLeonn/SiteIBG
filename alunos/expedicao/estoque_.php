<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Dashboard Industria</title>
    <!-- Bootstrap core CSS -->
	<!-- CSS do Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- JS do Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap CSS -->




<!--<link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">-->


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
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Controle de Estoque</a>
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
            <a class="nav-link active" href="#">
              <img src = "../icones/estoque.png" width="20"><span data-feather="file"></span>
              Estoque
            </a>
          </li>
         
          <li class="nav-item">
            <a class="nav-link" href="inventario.php">
             <img src = "../icones/inventario.png" width="20"> <span data-feather="bar-chart-2"></span>
              Inventário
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
          <span>Salvos</span>
          <a class="link-secondary" href="#" aria-label="Add a new report">
            <span data-feather="plus-circle"></span>
          </a>
        </h6>
        <!--<ul class="nav flex-column mb-2">
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Entradas Hoje
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Expedição
            </a>
          </li>-->
          
          
        </ul>
      </div>
	  
    </nav>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h6>Posição do Estoque</h6>
        <div class="btn-toolbar mb-2 mb-md-0">
          
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addproduto">  
            Adicionar
          </button>
        </div>
      </div>

     
 
     <div class="container">
      <!-- Campo de busca -->
   <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar produto..." style="width: 300px;" autocomplete="off">



    <div class="table-responsive">
        <table class="table table-striped table-sm table-bordered" id="productTable" >
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Categoria</th>
                    <th>Descrição</th>
                    <th>Qtde</th>
                    <th>Unidade</th>
                    <th>Endereço</th>
                    <th>Validade</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'include.php';
                $sql = "SELECT * FROM tabproduto ORDER BY descricao";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($result)) {
                    $idproduto = $row['idproduto'];
                    $categoria = $row['categoria'];
                    $descricao = $row['descricao'];
                    $qtde = $row['qtde'];
                    $undref = $row['undref'];
                    $validade = empty($row["validade"]) ? null : date("d/m/Y", strtotime($row["validade"]));
                    $endereco = $row['endereco'];
					$emb = $row['embalagem'];
                ?>
                    <tr>
                        <td><?php echo $idproduto; ?></td>
                        <td><?php echo $categoria; ?></td>
                        <td class="product-description"><?php echo $descricao; ?></td>
                        <td style="color: blue;"><?php echo $qtde; ?></td>
                        <td><?php echo $undref; ?></td>
                        <td><?php echo $endereco; ?></td>
                        <td>
                        <!-- Botão Collapse -->
						
                        <button class="btn btn-sm btn-outline-secondary" type="button" 
    data-bs-toggle="collapse" data-bs-target="#collapseTransf<?php echo $idproduto; ?>" 
    aria-expanded="false" aria-controls="collapseTransf<?php echo $idproduto; ?>">
    +
</button>
					

                        <!-- Collapse -->
                        <div class="collapse mt-3" id="collapseTransf<?php echo $idproduto; ?>">
                            <div class="card card-body">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Produto</th>
                                            <th>Quantidade</th>
                                            <th>Validade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        
                                        $sqlTransf = "SELECT produto, undref, qtdecontrole, DATE_FORMAT(validade, '%d/%m/%Y') AS validade_formatada 
                                                      FROM transfestprod WHERE codprod = '$idproduto'";
                                        $resTransf = mysqli_query($conn, $sqlTransf);

                                        // Loop para exibir os dados
                                        while ($rowTransf = mysqli_fetch_assoc($resTransf)) {
                                            echo "<tr>";
                                            echo "<td>" . htmlspecialchars($rowTransf['produto']) . "</td>";
                                            echo "<td>" . htmlspecialchars($rowTransf['qtdecontrole']) . "</td>";
                                            echo "<td>" . htmlspecialchars($rowTransf['validade_formatada']) . "</td>";
                                            echo "</tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </td>
					<form method="post" action="delete_produto.php" onsubmit="return confirmDelete();">
    <td>
        <button type="submit" class="btn btn-light btn-sm">
            <img src="../icones/delete2.png" width="20" alt="Excluir">
        </button>
    </td>
    <input type="hidden" name="idproduto" value="<?php echo $idproduto; ?>">
</form>

										
	<td>
	
    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" 
        data-id="<?php echo $idproduto; ?>" data-bs-target="#edtproduto">
        <img src="../icones/editar.png" width="20">
		
    </button>
	</td>



                    </tr>
                <?php } ?>
            </tbody>
        </table>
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
              <label for="idproduto" class="form-label">ID Produto</label>
              <input type="text" class="form-control form-control-sm" id="idproduto" name="idproduto" required>
            </div>
            <!-- Categoria -->
            <div class="col-md-6">
              <label for="categoria" class="form-label">Categoria</label>
              <select class="form-select form-select-sm" id="categoria" name="categoria" required>
                <option selected disabled>Selecione...</option>
				<option value="Pães">Paes</option>
                <option value="Pastel">Pastel</option>
                <option value="Calzone">Calzone</option>
                <option value="Doces">Doces</option>
				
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
<?php
// Carregar informações do produto se o ID for passado
$produto = null;
if (isset($_GET['idproduto'])) {
    $idproduto = intval($_GET['idproduto']);
    $query = "SELECT * FROM tabproduto WHERE idproduto = $idproduto";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $produto = mysqli_fetch_assoc($result);
    }
}
?>
<div class="modal fade" id="edtproduto"  tabindex="-1" aria-labelledby="edtprodutoLabel" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCadastrarProdutoLabel">Editar Produto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formCadastrarProduto" method="POST" action="processa_prod.php">
        <div class="modal-body">
          <!-- Campo oculto para o ID do produto -->
         
          <div class="row g-2">
            <!-- ID Interno -->
            <div class="col-md-6">
              <label for="idproduto" class="form-label">ID Produto</label>
              <input type="text" class="form-control form-control-sm" id="idproduto" name="idproduto" value="<?php echo $idproduto;?>" >
            </div>
            <!-- Categoria -->
            <div class="col-md-6">
              <label for="categoria" class="form-label">Categoria</label>
              <input type="text"  class="form-control form-control-sm" name="categoria" id="categoria" value="<?php echo $categoria;?>" >
            </div>
          </div>
          <div class="row g-2 mt-2">
            <!-- Descrição -->
            <div class="col-md-12">
              <label for="descricao" class="form-label">Descrição</label>
              <input type="text" class="form-control form-control-sm" id="descricao" name="descricao" value="<?php echo $descricao;?>">
            </div>
          </div>
          <div class="row g-2 mt-2">
            <!-- Unidade de Referência -->
            <div class="col-md-4">
              <label for="undref" class="form-label">Unidade Ref.</label>
              <input type="text" class="form-control form-control-sm" id="undref" name="undref" value="<?php echo $undref;?>">
            </div>
            <div class="col-md-4">
              <label for="emb" class="form-label">Embalagem</label>
              <input type="text" class="form-control form-control-sm" id="emb" name="emb" value="<?php echo $emb;?>">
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



<script>
  function confirmDelete() {
    return confirm("Tem certeza que deseja deletar este produto?");
  }
</script>
<script>
function loadTransf() {
    var produto = document.getElementById("produto").value;

    // Enviar o ID do produto via AJAX
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "get_transf.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            // Atualizar o conteúdo do collapse
            document.getElementById("transfContent").innerHTML = xhr.responseText;
        }
    };
    xhr.send("idproduto=" + produto);
}

</script>
<script>
.collapseTransf {
  &:not(.show) {
    display: none;
  }
}

.collapsing {
  height: 0;
  overflow: hidden;
  @include transition($transition-collapse);

  &.collapse-horizontal {
    width: 0;
    height: auto;
    @include transition($transition-collapse-width);
  }
}
</script>


<script>
document.getElementById('searchInput').addEventListener('input', function () {
    const searchValue = this.value.trim().toLowerCase(); // Remove espaços extras e converte para minúsculas
    const tableRows = document.querySelectorAll('#productTable tbody tr');

    tableRows.forEach(row => {
        // Concatena o conteúdo de todas as colunas da linha
        const rowText = Array.from(row.querySelectorAll('td'))
            .map(td => td.textContent.trim().toLowerCase())
            .join(' ');

        // Verifica se o valor da busca está no texto da linha
        if (rowText.includes(searchValue)) {
            row.style.display = ''; // Mostra a linha
        } else {
            row.style.display = 'none'; // Oculta a linha
        }
    });
});


</script>
<script>

  // Se houver um ID do produto na URL, abra o modal automaticamente
  <?php if (isset($_GET['idproduto'])): ?>
      var modal = new bootstrap.Modal(document.getElementById('edtproduto'));
      modal.show();
  <?php endif; ?>
</script>







  </body>
</html>
